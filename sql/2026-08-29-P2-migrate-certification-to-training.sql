-- One-time Phase 2 migration (see PROJECT.md). Run once, into the empty
-- psrsearch_training_* tables, AFTER the P1 schema is in place. Legacy
-- psrsearch_certification* tables are left untouched and authoritative until
-- the Flask cutover (Phase 6). Validated on prod 2026-08-29: all row counts
-- match source, 0 progression divergences across 3241 members. The 335
-- attempt rows whose item is not in the derived level's set are a pre-existing
-- legacy anomaly (identical count in the source), not introduced here.
--
-- Phase 2: migrate the legacy certification data into psrsearch_training_*.
-- Preserves legacy ids (level.id = certifications.id, item.id =
-- certification_plot.id) so level_item / completion / attempt map by direct
-- join. Runs once into empty tables, in a transaction. Legacy tables untouched.

START TRANSACTION;

-- 1. the training registry row
INSERT INTO psrsearch_training
  (name, title, description, sort_order, credential_role, set_size, pass_threshold, active, created, modified)
VALUES
  ('certification', 'PSC Certification',
   'Learn to identify pulsars in data from the Green Bank Telescope.',
   1, 'psc-certified', 10, 80, 1, NOW(), NOW());
SET @t := LAST_INSERT_ID();

-- 2. levels (preserve id; handler = the old cert_name scoring key)
INSERT INTO psrsearch_training_level
  (id, training_id, level, sort_order, required, name, title, description, handler)
SELECT id, @t, cert_type, COALESCE(sort_order, cert_type, id), required,
       cert_name, cert_title, cert_description, cert_name
FROM psrsearch_certifications;

-- 3. items (preserve id; domain answers -> JSON answer_key)
INSERT INTO psrsearch_training_item
  (id, media_type, media_path, media_filename, label, hint_text, hint_image_name, hint_image_path, answer_key)
SELECT id, plot_type, plot_path, plot_filename, jname, hint_text, hint_image_name, hint_image_path,
       JSON_OBJECT('pulsar', COALESCE(pulsar,0), 'rfi', COALESCE(rfi,0),
                   'noise', COALESCE(noise,0), 'new', COALESCE(new,0))
FROM psrsearch_certification_plot;

-- 4. level <-> item memberships (ids preserved, so a direct copy)
INSERT INTO psrsearch_training_level_item (level_id, item_id)
SELECT cert_id, cert_plot_id FROM psrsearch_certification_sets;

-- 5. completions (~27k)
INSERT INTO psrsearch_training_completion (member_id, training_id, level_id, score, date)
SELECT member_id, @t, cert_id, score, `date`
FROM psrsearch_completed_certifications;

-- 6. in-progress attempts. The legacy current set has no level, so derive it
--    the way the app does: the member's next level = (max passed cert_id) + 1,
--    capped at the top level. Join to a real level row (orphans skipped).
INSERT INTO psrsearch_training_attempt
  (member_id, training_id, level_id, item_id, completed, is_correct)
SELECT ccs.member_id, @t, nl.id, ccs.cert_plot_id, ccs.completed, ccs.is_correct
FROM psrsearch_current_certification_set ccs
JOIN psrsearch_training_level nl
  ON nl.training_id = @t
 AND nl.id = LEAST(
       (SELECT MAX(id) FROM psrsearch_training_level WHERE training_id = @t),
       COALESCE((SELECT MAX(cc.cert_id) FROM psrsearch_completed_certifications cc
                 WHERE cc.member_id = ccs.member_id AND cc.score >= 80), 0) + 1
     );

-- 7. pages
INSERT INTO psrsearch_training_page (training_id, slug, content, modified, modified_by)
SELECT @t, slug, content, modified, modified_by FROM psrsearch_certification_pages;

COMMIT;

-- keep AUTO_INCREMENT past the preserved ids so new levels/items don't collide
SET @maxlvl := (SELECT MAX(id) FROM psrsearch_training_level);
SET @maxitem := (SELECT MAX(id) FROM psrsearch_training_item);
SET @s1 := CONCAT('ALTER TABLE psrsearch_training_level AUTO_INCREMENT=', @maxlvl + 1);
SET @s2 := CONCAT('ALTER TABLE psrsearch_training_item  AUTO_INCREMENT=', @maxitem + 1);
PREPARE p1 FROM @s1; EXECUTE p1; DEALLOCATE PREPARE p1;
PREPARE p2 FROM @s2; EXECUTE p2; DEALLOCATE PREPARE p2;
