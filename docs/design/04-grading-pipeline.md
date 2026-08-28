# The grading pipeline

This is the heart of the system: how a candidate plot goes from "just loaded" to "graded by
consensus." Four tables carry it — `plots`, `unfinished_plots`, `viewed_plots`,
`finished_plots` — and the movement between them is the pipeline.

## 1. Candidates arrive: `psrsearch_plots`

Pulsar-search pipelines (running elsewhere) produce diagnostic plots for candidate signals and
load them into `psrsearch_plots` — ~11.6M rows. Each row is one candidate: a `filename` /
`directory` for the diagnostic image, the measured parameters (`period`, `DM`, `chi2`, `mjd`,
sky position as both `RA_*`/`Dec_*` and decimal `ra`/`dec`, `l`/`b`, S/N-related fields, AI
scores like `ubc_ai` and `peace_score`), a `telescope`, a `survey_id`, and two important
classifiers:

- **`plot_type`** — the kind of candidate: prepfold (a folded-profile candidate, `plot_type=1`)
  or single-pulse (`plot_type=2`). The viewer and the queue treat the two differently.
- **`data_type`** — the plot's lifecycle/handling state (an ungraded candidate is `data_type=1`;
  finished and other states use other values). The autoselector only draws ungraded candidates.

## 2. The work queue: the autoselector → `unfinished_plots`

A member does not grade arbitrary plots; they grade from a **staged work queue**. For each
survey, `Plots::stage_unfinished_plots($survey_id, $total)` fills `psrsearch_unfinished_plots`
with candidates that still need votes, up to a target size, **proportioned across plot types**
so graders see a representative mix of prepfold and single-pulse candidates rather than a run of
one kind.

The proportioning works from live counts: it measures how many ungraded prepfold vs.
single-pulse plots exist and how many of each are already queued, computes target counts that
preserve that ratio (bounded by what is actually available), and inserts the shortfall. Because
the target is always capped by the available pool, the queue can never ask for more of a scarce
type than exists.

Each `unfinished_plots` row is a queued candidate for a member/team with a `state`
(`3` = to be graded, `2` = skipped) and a `weight`. The queue is maintained **insert-only**
during staging (`INSERT … ON DUPLICATE KEY UPDATE`), and re-staged regularly by cron — so it is
self-healing: transient skew corrects on the next run, and nothing is lost.

## 3. Voting: the plot viewer → `psrsearch_viewed_plots`

A member opens the **plot viewer** on the next queued candidate. The viewer renders the
diagnostic image plus interactive charts (for prepfold: the four sub-plots — profile, subints,
subbands, DM curve; for single-pulse: the S/N and DM histograms), the candidate's parameters,
and — as reference context fetched from public services — a galactic-DM estimate and matches
against known-pulsar catalogs.

The member records a judgment. A grade is one row per `(plot, member)` in `viewed_plots`:

- the four prepfold sub-ratings (`profile`, `subints`, `subbands`, `DM`) when applicable;
- the overall classification flags — `noise`, `rfi`, `maybe`, `new_pulsar`, and `known` (with
  the known source name);
- a free-text `comment`;
- the `team_id` the member graded under, and a **`weight`**.

The **weight** is the mechanism that lets experience matter: a certified or expert grader's
vote can count for more than a novice's, so consensus is not simply one-member-one-vote. The
write is idempotent — grading the same plot again updates the existing row
(`INSERT … ON DUPLICATE KEY UPDATE` keyed on `plot_id`+`member_id`) rather than adding a second
vote. A member may also **skip** a plot (advancing without voting; the queue row is marked
`state=2`) or **ungrade** (retract a vote).

## 4. Consensus: `psrsearch_finished_plots`

A candidate is **finished** when the summed weight of its votes reaches the survey's
`grade_nmembers` threshold. At that point:

- a row is written to `psrsearch_finished_plots` holding the **consensus verdict** — the
  agreed `noise` / `rfi` / `maybe` / `known` / `new_pulsar` classification — together with the
  aggregate sub-scores and the vote tallies (`count`, `wcount`) and a `score`;
- the candidate is removed from the work queue (`unfinished_plots`), so no one is asked to
  grade an already-decided plot.

`finished_plots` is the durable, per-candidate outcome of the whole exercise — the answer to
"what did the collaboration decide about this candidate." New-pulsar decisions here are the
scientific product: candidates the crowd flagged as likely real pulsars, for expert follow-up.

## Keeping the derived data honest

Two derived stores follow from votes, and both are kept consistent incrementally *and* by a
periodic full recompute:

- **`finished_plots`** is synced from `viewed_plots` as votes cross (or fall back below) the
  threshold — a grade can finish a plot, an ungrade can unfinish it.
- **the rollup caches** (`surveys_total_rollup`, the team rollups) hold denormalized counts
  (how many finished, how many new pulsars, …) for dashboards; they are bumped on each grade
  and fully re-derived from ground truth by cron.

Because the incremental writers can occasionally get a count wrong under concurrency, the design
leans on the cron's periodic recompute as the backstop — "keep it correct as we go, but a
nightly job fixes it up if we slip." See [rollups & cron](05-rollups-and-cron.md).
