# Operations & troubleshooting

This chapter is the operator's field guide: the moving parts that can break, the symptoms they
produce, and safe practices for touching data.

## The two databases

The component runs against **two** databases (see [Design → Architecture](../design/01-architecture.md#two-databases)):

- the **HubZero CMS** database (`jos_*`) — accounts, ORCID auth links, sessions;
- the dedicated **`psrsearch`** database (`psrsearch_*`) — all grading data.

The component reaches the second through its own connection, configured by the
`psrsearch_dbhost` / `psrsearch_db` / `psrsearch_dbuser` / `psrsearch_dbpassword` keys in the
site configuration. **These must live in the main site config, not in a stray per-file config**
— HubZero merges every file in the app's `config/` directory into the live application config,
so a misplaced config file (for instance, test credentials) can silently override the real
database connection for every request. This exact mistake is the cause of one of the symptoms
below.

## Symptom → cause

**Everyone is suddenly asked to register / the app bounces every user to the registration
page.**
The component is talking to the wrong `psrsearch` database (or the connection is failing and
falling back). Member lookups return nothing, so every logged-in user looks unregistered.
*Check:* which database the app is actually connected to — confirm the live `psrsearch_db`
config value, and that no stray file in the app `config/` dir is overriding it. This is almost
always a configuration/connection problem, not lost data — the members are fine, they're just
unreachable through the wrong connection.

**A user says "it works for me but not for them."**
A per-member issue: their `usermap` link, their roles, or their survey/team standing. *Check:*
[impersonate](01-console.md#members-panel) the member to see exactly what they see, and inspect
their `members_roles` and `surveys_members`/`teams_members` rows.

**Dashboard / leaderboard numbers look wrong.**
A rollup cache has drifted. *Fix:* let (or trigger) the `psrsearchRollups` cron, which
recomputes the totals from ground truth. Don't hand-edit rollup rows — they'll be overwritten.
See [queues & cron](04-queues-and-cron.md).

**A survey's grading queue is empty though it has ungraded plots.**
The work queue wasn't staged. *Fix:* trigger a Reload on the survey (or wait for
`psrsearchStageUnfinishedPlots`). If still empty, confirm the survey has `data_type=1`
(ungraded) plots left.

**Uploads (e.g. a screenshot on a report) fail with an "anti-virus scan failed" message.**
This is a HubZero-level issue, not a psrsearch one: the upload virus scanner (ClamAV) isn't
answering — usually the `clamd` daemon isn't running or its signature database is stale, so the
scan errors and the upload is (correctly) rejected fail-closed. *Fix:* an operations task on the
host — ensure the `clamd` service is up and `freshclam` has refreshed the database.

## Admin list performance

The admin lists and dashboard read the largest tables in the database, and a few of their
queries depend on secondary indexes to stay fast. If an admin page renders slowly (seconds, not
milliseconds), a missing index is the usual cause. These indexes are recorded in `my_schema.sql`
and must exist on the live DB:

| index | table | what full-scans without it |
|-------|-------|----------------------------|
| `ndx_created` | `viewed_plots` (~5.6M rows) | dashboard "plots graded · 7/30 days" — ~1.3s each → ~2ms |
| `ndx_school_id` | `members` | schools list's per-school member count, and sort-by-members |
| `ndx_school_id` | `teams` | schools list's per-school team count and team pills |
| `ndx_team_id` | `teams_members` | teams list's per-team member count |

To check they're present: `SHOW INDEX FROM psrsearch_viewed_plots;` (and the other three
tables). If one is missing, re-adding it is a safe, online, reversible operation — for a large
table use `ALTER TABLE … ADD INDEX … , ALGORITHM=INPLACE, LOCK=NONE;` so it doesn't block
grading writes while it builds.

The schools and teams lists also compute their counts with **aggregate joins**
(`LEFT JOIN (SELECT … COUNT(*) … GROUP BY fk)`) rather than a correlated subquery per row, so
the counting work doesn't grow with the page size and sort-by-count doesn't re-run a subquery
for every row. If you add a new count column to one of these lists, follow the same shape.

## Safe data practices

The grading data is valuable and partly irreplaceable. Rules of thumb:

- **Never hand-edit `viewed_plots` or `finished_plots` to fix a number.** Those are the ground
  truth; the caches derive from them. Fix the cache by recomputing it, not the truth by guessing.
- **Caches are disposable.** `unfinished_plots`, the `*_rollup` tables, `plots_tranche`, and
  `search_cache` can all be rebuilt by the cron/autoselector. If one looks corrupt, prefer
  clearing and letting it rebuild over surgical edits.
- **Back up before any manual change**, and prefer a reversible, single-purpose SQL statement
  you can show and undo over a broad `UPDATE`. Keep a note of what you changed and why.
- **Two ids, never conflated.** When reconciling by hand, remember a person is a HubZero
  `user_id` **and** a psrsearch `member_id` joined only by `usermap`. Most "wrong member" bugs
  come from mixing the two.

## Where to look

- **Cron activity** — the HubZero cron log (look for `psrsearchStageUnfinishedPlots` /
  `psrsearchRollups`).
- **PHP errors** — the site's PHP error log; a fatal in a controller shows here.
- **Auth/session** — the HubZero auth log and `jos_session`; ORCID login issues surface there.
- **Grading ground truth** — `viewed_plots` (votes) and `finished_plots` (verdicts) in the
  `psrsearch` DB are the authoritative record of what was decided.
