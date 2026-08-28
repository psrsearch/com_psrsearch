# Rollups & cron

Dashboards need aggregate numbers — how many plots a survey has, how many are finished, how many
new pulsars a team has found this week — over tables far too large to `COUNT()` on every page
load. The system keeps those aggregates in **rollup caches**, maintained two ways: bumped
incrementally as grades happen, and fully re-derived from ground truth by a nightly **cron**.

## The rollup tables

| Table | Grain | Holds |
|-------|-------|-------|
| `psrsearch_surveys_total_rollup` | per survey | `plot_count`, `finished_count`, `view_count`, and per-verdict counts (`new_count`, `known_count`, `maybe_count`, `rfi_count`, `noise_count`) |
| `psrsearch_teams_total_rollup` | per team | lifetime per-team tallies |
| `psrsearch_teams_yearly_rollup` | per team, per year | annual tallies |
| `psrsearch_teams_monthly_rollup` | per team, per month | monthly tallies |
| `psrsearch_teams_weekly_rollup` | per team, per week | weekly tallies (the "this week" leaderboards) |

These are pure caches: every number in them is derivable from `viewed_plots` + `finished_plots`.
They exist only so the dashboards and leaderboards are fast.

## Two ways they stay current

**Incrementally, on each grade.** When a member records or retracts a grade, the relevant
counters are bumped (`REPLACE INTO … rollup`, `view_count += 1`, verdict counters adjusted as
a plot's consensus changes). This keeps the dashboards live between cron runs.

**By full recompute, on a schedule.** The incremental writers can slip — a race between two
graders, a half-applied change, a bug — and a cache that drifts silently is worse than a slow
one. So the model is explicit: *keep it correct as we go, but a periodic job re-derives the
truth.* `ViewedPlots::rollupSurveyTotals()` (and the team equivalents) recompute each rollup
row from a fresh aggregation over the ground-truth tables and `REPLACE` the cached row — so any
accumulated drift is erased on the next run.

This is a deliberate design stance, not an accident: the incremental path is an optimization,
and the recompute is the source of truth. It means a correctness bug in the incremental path
is a *transient* wrong number on a dashboard, not permanent data loss.

## The cron jobs

The scheduled work lives in a cron plugin (`plugins/cron/psrsearch`), which HubZero's scheduler
runs on an interval. Its two main tasks:

- **`psrsearchRollups`** — recompute the survey and team rollups from ground truth
  (the reconciliation described above).
- **`psrsearchStageUnfinishedPlots`** — for every survey, call
  `Plots::stage_unfinished_plots($survey_id, 20000)` to top up and re-proportion the
  `unfinished_plots` work queue (see [the grading pipeline](04-grading-pipeline.md#2-the-work-queue-the-autoselector--unfinished_plots)).

Because staging is insert-only and rollups are recomputed wholesale, the cron is safe to run
repeatedly and is the system's self-healing mechanism: queues refill, proportions rebalance, and
cached totals reconcile, every run.

## Manual re-staging

A survey manager can force a re-stage of a survey's queue from the survey page (the "reload"
action) rather than waiting for cron. Because that action runs the same expensive 20k-row
staging job, it is a token-protected POST restricted to managers/owners — not a bare GET link
that any page (or crawler) could trigger repeatedly as a denial-of-service. See the
[administration guide](../admin/04-queues-and-cron.md).
