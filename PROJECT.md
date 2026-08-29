# psrsearch training framework — generalizing certification into `psrsearch_training_*`

## ADMIN IA (2026-08-29): top menu is now "Trainings"

`Admin → Trainings` lists the registry (`/admin/trainings`); each training opens
the same framework-backed editor scoped by id (`/admin/trainings/<id>/…`, levels
→ items → pages, create/meta/reorder), and "Member scores" is the preserved
certification score report (reads the shared `completed_certifications` ledger —
the one legacy-compat view). Creating a training is a form on the list page.
The editor edits the `training_*` tables for every training including
certification; since Flask serves frozen legacy content, certification content
edits there are dev-only until go-live (the score report stays live via the
shared ledger). The old `/admin/certifications/*` routes still resolve
(defaulting to the certification training) for any stale bookmarks.

## CURRENT STATUS (2026-08-29): IN DEVELOPMENT — Flask remains the live certification

The generic framework (schema, migration, `Training` model, admin/member wiring,
tests) is **built and committed**, but the **live cutover was rolled back**:
Flask is still the main certification and the framework is not wired to the live
flow. Concretely:

- **Live now:** Flask serves `/psrsearch/certification` (Apache proxy restored);
  the PHP member flow (`/psrsearch/training`), the admin cert editor, and
  `teams.php` all run on the **legacy** `psrsearch_certification*` tables again
  (reverted the P4/P5 wiring — see commit history). Everything Flask-adjacent is
  coherent on the legacy tables.
- **Dev, not live:** the `psrsearch_training_*` tables (holding a one-time
  migrated snapshot, now going stale as Flask writes legacy), `models/Training.php`,
  and its tests. Kept as committed work-in-progress.
- **What actually drifts:** the Flask content (levels, plots, level↔plot sets)
  has been static for years — Flask only *reads* it. The sole live-changing data
  is **certification grades** (`completed_certifications`) plus transient
  in-progress sets (`current_certification_set`). So the migrated content
  snapshot stays valid; only grades accumulate.
- **Grade ledger is shared (implemented).** `models/Training.php` reads and
  writes certification grades in the legacy `psrsearch_completed_certifications`
  table (keyed by cert_id = the level id, scoped to a training via the
  training_level join), NOT in `training_completion`. So Flask and the framework
  share one grade ledger — always consistent, parallel-safe, and go-live needs
  **no grade sync**. Validated live: the model's rung matches legacy for all
  3,241 members. `psrsearch_training_completion` is therefore currently unused
  (holds the P2 snapshot); a future non-certification training would use it,
  with a planned one-time grade migration at that point (writing foreign
  cert_ids into the legacy ledger would confuse live Flask). In-progress
  attempts still use `training_attempt` (transient; grades are the ledger).
- **To go live**, re-apply the reverted controller wiring (P4/P5 commits) and the
  Apache redirect (P6). No data step required.

## Goal

Turn the single hard-wired certification ladder into a general **training**
framework: multiple independent laddered trainings, each a sequence of levels a
member climbs, each granting its own credential. The pulsar certification (the
Flask clone we ported) becomes **training #1** inside this framework, with its
data migrated into the new tables.

## Decisions (locked)

1. **New `psrsearch_training_*` table family**, generic. Certification is one
   instance, not a special case in the schema.
2. **Framework first** — no second concrete training yet. The generic item
   schema is shaped by certification's real needs (its only concrete instance)
   and kept flexible (JSON answer key) so a future training doesn't force a
   schema change.
3. **Migrate** the existing certification data into the new tables (5 levels,
   ~700 plots, ~27k completions, in-progress attempts, pages). One-time copy.
4. **Per-training credential/role** — completion grants a training-specific psc
   role. Certification keeps `members.status = 2` + `psc-certified` for back-
   compat; the framework also records completion generically.
5. **Flask cutover (forced by #3).** Flask reads *and writes* every legacy cert
   table (it runs the whole grading flow). Once the authoritative data moves,
   Flask can no longer serve certification. The PHP clone is feature-complete,
   so **Flask's `/certification*` routes are retired and redirected to
   `/psrsearch/training/certification`.** This reverses the earlier
   "append-only / keep Flask" stance — that was gated on Flask staying live for
   certification; migrating means it no longer does.

## Target schema

All additive; legacy `psrsearch_certification*` tables are left in place until
the cutover is verified, then dropped in a final phase (kept as a backup dump).

### `psrsearch_training` — the registry (one row per training/ladder)
| col | notes |
|---|---|
| id | PK |
| name | slug, used in URL (`certification`) |
| title, description | display |
| sort_order | order among trainings |
| credential_role | psc role granted on completion (`psc-certified`), NULL = none |
| set_size | plots drawn per attempt (default 10) |
| pass_threshold | score to pass a level (default 80) |
| active | tinyint |

### `psrsearch_training_level` — the rungs (generalizes `certifications`)
| col | from |
|---|---|
| id | PK |
| training_id | FK → training |
| level | was `cert_type` (granted level, editable field) |
| sort_order | was the ladder order we just added |
| required | was `required` (grandfather rule) |
| name | was `cert_name` (slug within training) |
| title | was `cert_title` |
| description | was `cert_description` |
| handler | was `cert_name` used as the scoring key (pulsar/knownpulsar/rfi/full/singlepulse) — selects the evaluate_answer rule |

### `psrsearch_training_item` — the questions (generalizes `certification_plot`)
| col | from |
|---|---|
| id | PK |
| media_type | was `plot_type` |
| media_path | was `plot_path` |
| media_filename | was `plot_filename` |
| label | was `jname` (also the knownpulsar answer) |
| hint_text | was `hint_text` |
| hint_image_name, hint_image_path | same |
| answer_key | **JSON** — the flexible answer payload. For certification: `{"pulsar":0,"rfi":0,"noise":1,"new":0}`. Keeps the framework domain-agnostic. |

### `psrsearch_training_level_item` — M:N (generalizes `certification_sets`)
`(level_id, item_id)` PK.

### `psrsearch_training_attempt` — in-progress set (generalizes `current_certification_set`)
Adds the scoping the legacy table lacked:
`id, member_id, training_id, level_id, item_id, completed, is_correct`, KEY
`(member_id, training_id)`. A member can now hold one attempt **per training**.

### `psrsearch_training_completion` — passes/fails (generalizes `completed_certifications`)
`id, member_id, training_id, level_id, score, date`, KEY `(member_id, training_id)`.

### `psrsearch_training_page` — editable pages (generalizes `certification_pages`)
`(training_id, slug)` PK, `content MEDIUMTEXT, modified, modified_by`.

## Legacy → new data migration (one-time, scripted in SQL, recorded in my_schema.sql)

1. Insert the `certification` training row (id captured as `@t`), with
   credential_role `psc-certified`, set_size 10, pass_threshold 80.
2. `certifications` → `training_level` (training_id=@t, level=cert_type,
   sort_order, required, name=cert_name, title, description, handler=cert_name).
   Keep a `legacy_cert_id → level_id` map.
3. `certification_plot` → `training_item` (map columns; answer_key =
   JSON_OBJECT('pulsar',pulsar,'rfi',rfi,'noise',noise,'new',new)). Keep a
   `legacy_plot_id → item_id` map.
4. `certification_sets` → `training_level_item` via the two maps.
5. `completed_certifications` → `training_completion` (training_id=@t,
   level_id via map, member_id, score, date). ~27k rows.
6. `current_certification_set` → `training_attempt` (training_id=@t, member_id,
   item_id via map, completed, is_correct; level_id derived from the item's
   level — a member's current set belongs to one level).
7. `certification_pages` → `training_page` (training_id=@t, slug, content).

The maps are done in SQL with joins on the legacy ids (no app code needed).

## Model / controller refactor

- New `models/Training.php` — the generic engine: `trainings()`, `training($slug)`,
  `levels($training_id)`, `member_rung`, `next_level`, `is_complete`,
  `start_attempt`, `current_item`, `progress`, `grade`, `finish`, `reset`,
  `grant_credential`, plus level/item/page CRUD and reorder. The ladder logic
  we just wrote in `Certifications.php` moves here, generalized by training_id.
- `evaluate_answer` (pure, per-`handler` scoring) moves in unchanged — it is
  already keyed by name; `handler` supplies that key, `answer_key` JSON supplies
  the plot's expected values.
- `controllers/training.php` already dispatches by `module` (= training slug).
  It switches from the certification-specific model to `Training` scoped by the
  registry row. `certification` stops being hard-coded as the only module.
- `controllers/admin.php` cert tasks become training-scoped (a training picker;
  levels/items/pages editor per training). The card editor we just built
  generalizes to "levels of the selected training."
- `teams.php` uses `neoteric_certification_level` — repoint to the certification
  training's rung (or keep a thin compat shim).

## Flask cutover

- Redirect Flask `/certification` and `/certification/<...>` (and `?nextlevel=`)
  to `https://<host>/psrsearch/training/certification`. One small change in
  `views.py` (or the web-server rewrite) — the PHP flow fully replaces it.
- Verify no other Flask route reads the cert tables (grep confirmed only the
  certification views do).

## Phases (each committed, tests green before moving on)

- **P1 — Schema.** ✅ 7 tables in prod + `psrsearch_test`, recorded in `my_schema.sql`.
- **P2 — Migration.** ✅ Legacy → new copied; all counts match, 0 progression
  divergences across 3,241 members. Script in `sql/2026-08-29-P2-*.sql`.
- **P3 — `Training` model + tests.** ✅ `models/Training.php` + 15 flow tests.
- **P4 — Member flow wired** to the `Training` model. Built + verified live,
  then **ROLLED BACK** — `training.php` restored to the legacy model so the PHP
  flow stays consistent with Flask. Re-apply from the P4 commit when going live.
- **P5 — Admin** editor moved onto the new tables (+ 8 CRUD tests, model methods
  retained). Wiring built + verified live, then **ROLLED BACK** — `admin.php`
  and `teams.php` restored to the legacy model. Re-apply from the P5 commit.
- **P6 — Flask cutover.** Done + verified, then **ROLLED BACK**: Apache restored
  to proxy Flask at `/psrsearch/certification`
  (`/etc/httpd/pulsars.conf.d/certification.conf`). Flask remains the live path.
- **P7 — Decommission.** Not started (blocked until the framework goes live).

## Post-cutover follow-ups

- ✅ `teams.php` repointed to `Training::rung_for($member_id, 'certification')`
  so its certification column reflects post-cutover progress.
- Generalize the admin from the single `certification` slug to a training
  picker when a second training is added (the model is already per-training).
- Retire the legacy `Certifications` model at P7 (its pure scorer,
  `evaluate_answer`, is still shared by `Training::grade` — move it across).

## Safety

- Legacy tables stay authoritative until P6; the new tables are populated and
  exercised in parallel first. No destructive step before the cutover is proven.
- `mysqldump` of all cert + training tables before P2 and before P7.
- Everything reversible until P7 (drop) — which is deferred and explicit.
