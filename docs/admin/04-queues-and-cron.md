# Queues & cron

The work members grade from is a **staged queue**, kept full and balanced by scheduled jobs.
This chapter explains that machinery from an operator's point of view; the design rationale is
in [Design → Rollups & cron](../design/05-rollups-and-cron.md).

## The work queue

Members don't hunt for plots — they grade from `psrsearch_unfinished_plots`, a per-survey queue
of candidates that still need votes. The **autoselector** (`Plots::stage_unfinished_plots`)
fills it, proportioned across plot types (prepfold vs. single-pulse) so graders see a
representative mix. As candidates reach consensus they leave the queue; the queue is topped up
again on a schedule.

The queue is a **cache of work to do**, not source data. It's safe to let it drain and refill;
nothing is lost if it's wrong for a while, because the next staging run rebuilds it and no grade
lives there (grades are in `viewed_plots`).

## The cron jobs

Scheduled work runs from the cron plugin (`plugins/cron/psrsearch`), invoked by HubZero's
scheduler. The two tasks that matter operationally:

- **`psrsearchStageUnfinishedPlots`** — for every survey, re-stage and re-proportion the work
  queue (up to ~20,000 rows per survey). This is what keeps graders supplied.
- **`psrsearchRollups`** — recompute the survey and team rollup caches from ground truth, so the
  dashboard/leaderboard numbers are correct even if an incremental update slipped.

Both are safe to run repeatedly — staging is insert-only and rollups are recomputed wholesale,
so the cron is the system's **self-healing** mechanism. If dashboards look off or queues look
thin, the first question is "is cron running?"

### Checking cron

The cron plugin logs its runs (start/end of each task) to the HubZero cron log. A healthy system
shows `psrsearchStageUnfinishedPlots` and `psrsearchRollups` executing on their interval. A long
gap in those log lines means the scheduler isn't firing the plugin — that's an operations
problem (the scheduler), not a data problem.

## The manual "reload"

A survey manager can force a re-stage of their survey's queue without waiting for cron — the
**Reload** control on the survey page. It runs the same ~20k-row staging job for that one survey.

Because it's expensive, Reload is a **manager/owner-only, token-protected POST** — deliberately
a button, not a link. (An earlier version was a plain GET link, which meant any page or crawler
that hit the URL could trigger the heavy staging job repeatedly — a denial-of-service foot-gun.
It is now POST-gated and authorized.) Use it when you've just loaded new candidates into a
survey and want graders to see them immediately.

## When to intervene by hand

Almost never — prefer letting cron reconcile. But if you must:

- **A survey's dashboard counts look wrong.** Wait for (or trigger) `psrsearchRollups`; it
  re-derives the totals from `viewed_plots`/`finished_plots`. Don't hand-edit rollup rows —
  they'll be overwritten.
- **A survey's queue is empty but has ungraded plots.** Trigger a Reload (or wait for
  `psrsearchStageUnfinishedPlots`). If it stays empty, check that the survey actually has
  `data_type=1` (ungraded) plots remaining.
- **Never** hand-edit `viewed_plots` or `finished_plots` to "fix" a count — those are the
  ground truth the caches are derived *from*. See [operations](06-operations.md) for safe
  data practices.
