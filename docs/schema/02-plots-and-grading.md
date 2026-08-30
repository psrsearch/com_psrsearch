# Plots & grading

The candidate plots and the three tables that carry them through grading. This is the largest
data by far — ~11.6M `plots`, ~5M `viewed_plots`, ~1.4M `finished_plots`. For the narrative of
how these move, see [Design → The grading pipeline](../design/04-grading-pipeline.md).

## `plots`

One row per candidate: a diagnostic plot and its measured parameters.

| Column | Type | Notes |
|--------|------|-------|
| `plot_id` | int, **PK** | candidate id |
| `survey_id` | tinyint | → `surveys.survey_id` |
| `filename`, `directory` | varchar(100) | the diagnostic image on disk |
| `plot_type` | tinyint | **`1` prepfold** (folded-profile candidate) · **`2` single-pulse** |
| `data_type` | int | lifecycle/handling state; ungraded candidates are `data_type=1` (the autoselector draws these) |
| `period`, `pdot` | double/float | spin period and its derivative |
| `DM`, `lowdm`, `highdm` | float | dispersion measure and search range |
| `chi2` | float | reduced χ² of the fold |
| `mjd` | float | epoch |
| `RA_hr`, `RA_min`, `RA_sec`, `Dec_deg`, `Dec_min`, `Dec_sec` | | sky position (sexagesimal) |
| `ra`, `dec`, `l`, `b` | float | sky position (decimal degrees; equatorial and galactic) |
| `freq_channels`, `lowfreq`, `highfreq` | | observing band |
| `intervals`, `profile_bins`, `ndms`, `observation_length`, `tsample` | | fold/search dimensions |
| `dm0_chisqr_comparison`, `known_rfi_freq_diff`, `phase_wiggle_time`, `phase_wiggle_freq` | float | diagnostic metrics used by search filters |
| `ubc_ai`, `ubc_ai_v2`, `peace_score` | float | machine-classifier scores |
| `telescope` | varchar(100) | |
| `candidate` | varchar(100) | pipeline candidate label |
| `processed` | datetime | when loaded/processed |
| `post` | int | id of the forum thread discussing this plot, if any (see `plots.php::postTask`) |

The many diagnostic columns (`dm0_chisqr_comparison`, `phase_wiggle_*`, the AI scores) are the
filter axes of the [search](../developer/README.md) feature — a way to slice the candidate pool
by pipeline metrics.

## `viewed_plots`

One **vote** per `(plot, member)` — the record of a member's judgment.

| Column | Type | Notes |
|--------|------|-------|
| `viewed_plot_id` | int, **PK** | |
| `plot_id` | int | → `plots.plot_id` |
| `survey_id` | int | → `surveys.survey_id` |
| `member_id` | int | → `members.member_id` (the grader) |
| `team_id` | int | the team the member graded under |
| `profile`, `subints`, `subbands`, `DM` | int | the four prepfold sub-ratings |
| `noise`, `rfi`, `maybe`, `new_pulsar` | tinyint(1) | overall classification flags |
| `known` | varchar(45) | known-source name, if graded "known" |
| `comment` | varchar(200) | free-text note |
| `weight` | float | **the vote's weight** (experience-scaled; consensus sums weights, not votes) |
| `created`, `modified` | datetime | |

The write is idempotent per `(plot_id, member_id)` — regrading updates the existing row rather
than adding a second vote (`INSERT … ON DUPLICATE KEY UPDATE`).

Indexed on `created` (`ndx_created`) as well as `plot_id`/`member_id`/`team_id`/`survey_id`.
`created` is indexed because this ~5.6M-row table is the source of the admin dashboard's
"plots graded in the last 7/30 days" trends; without it those `COUNT(*) … WHERE created >= ?`
queries full-scan the table (~1.3s each). See
[Operations → performance](../admin/06-operations.md#admin-list-performance).

## `finished_plots`

One row per candidate that has reached consensus — the durable per-candidate outcome.

| Column | Type | Notes |
|--------|------|-------|
| `plot_id` | int, **PK** | → `plots.plot_id` |
| `survey_id` | int | → `surveys.survey_id` |
| `profile`, `subints`, `subbands`, `dmcurve` | float | aggregate sub-scores |
| `score` | float, indexed | overall consensus score |
| `noise`, `rfi`, `maybe`, `known`, `new_pulsar` | tinyint(1) | **the consensus verdict** |
| `count` | int | number of votes |
| `wcount` | int | summed vote weight (what crossed `grade_nmembers`) |
| `sub_date` | datetime | when finalized |

A plot appears here once its summed weight in `viewed_plots` reaches the survey's
`grade_nmembers`; a subsequent ungrade can remove it. The `new_pulsar` rows are the scientific
product — candidates the collaboration judged likely-real.

## `unfinished_plots`

The **work queue**: which candidates still need votes, staged per survey by the autoselector.

| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint, **PK** | |
| `plot_id` | int | → `plots.plot_id` |
| `survey_id` | int | → `surveys.survey_id` |
| `member_id` | int | the member the row is queued for (`0` for the shared pool) |
| `team_id` | int | |
| `state` | int | **`3` = to be graded · `2` = skipped** |
| `weight` | float | accumulated weight so far |
| `created`, `modified` | datetime | |

Populated by `Plots::stage_unfinished_plots()` (insert-only, proportioned across `plot_type`),
drained as plots finish, and re-staged by [cron](../design/05-rollups-and-cron.md). A plot is
removed here once it finishes.

## `plots_tranche`

A per-member serialized slice of the queue — the ordered batch of `plot_id`s a member is
currently working through, so the viewer's next/previous navigation is stable across requests.

| Column | Type | Notes |
|--------|------|-------|
| `tranche_id` | int, **PK** | |
| `member_id` | int | → `members.member_id` |
| `survey_id` | int | |
| `tranche` | text | JSON-serialized ordered list of `plot_id`s |
| `created`, `modified` | datetime | |
