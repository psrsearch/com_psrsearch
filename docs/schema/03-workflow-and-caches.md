# Workflow & caches

The remaining tables: the request/approval workflow, the event log, the denormalized rollup
caches that power dashboards, the certification subsystem, and the search cache.

## `requests`

A small generic approval workflow used for joining teams/surveys and for role grants (see
[Design → The domain model](../design/03-domain-model.md#requests-joining-and-role-changes)).

| Column | Type | Notes |
|--------|------|-------|
| `id` | int, **PK** | |
| `category` | varchar(255) | `role` · `survey` · `team` |
| `type` | varchar(255) | e.g. `member`, `team_member` |
| `target_id` | int | the survey or team the request concerns |
| `member_id` | int | the requester → `members.member_id` |
| `comment` | text | optional message |
| `state` | int | **`1` = pending · `0` = resolved** |
| `action` | varchar(255) | resolution: `accepted` · `rejected` · `cancelled` |
| `created` / `created_by` / `modified` / `modified_by` | | audit |

Read via the typed helpers `Requests::team_requests()`, `survey_requests()`, `role_requests()`,
each filtering by category and (optionally) state.

## `event_log`

A lightweight session/activity log, used for the "last activity" figures and per-member
activity history.

| Column | Type | Notes |
|--------|------|-------|
| `event_id` | int, **PK** | |
| `member_id` | int | → `members.member_id` |
| `event` | int | event code |
| `loggedtime` | int | epoch seconds |
| `login` | datetime | session start |
| `logout` | datetime | last-seen time (updated on each page load; **not** a true logout) |

`login` is opened on the first psrsearch page load of a session; `logout` is bumped to "now" on
each subsequent load, so `TIMEDIFF(logout, login)` approximates session duration on the activity
pages.

## The rollup caches

Denormalized aggregate counts for dashboards and leaderboards — all derivable from
`viewed_plots` + `finished_plots`, kept current incrementally and re-derived by
[cron](../design/05-rollups-and-cron.md).

### `surveys_total_rollup` (per survey)

| Column | Type | Notes |
|--------|------|-------|
| `survey_id` | int, **PK** | |
| `plot_count` | int | candidates in the survey |
| `finished_count` | int | candidates reached consensus |
| `view_count` | int | total votes cast |
| `new_count`, `known_count`, `maybe_count`, `rfi_count`, `noise_count` | int | per-verdict tallies |
| `created` / `created_by` / `modified` / `modified_by` | | audit |

### `teams_total_rollup`, `teams_yearly_rollup`, `teams_monthly_rollup`, `teams_weekly_rollup`

Per-team tallies at four grains — lifetime, per year, per month, per week. The weekly rollup
backs the "this week" team leaderboards; the others back the longer-horizon dashboards. Each is
a `REPLACE`-managed cache keyed on the team (and the period, for the time-bucketed ones).

## Certification

The tables behind the [certification](../design/06-api-and-integrations.md#certification)
subsystem that gates `cert_required` surveys.

| Table | Key | Holds |
|-------|-----|-------|
| `certifications` | `id` | certification definitions: `cert_type`, `cert_name`, `cert_title`, `cert_description` |
| `certification_sets` | `(cert_id, cert_plot_id)` | the plots that make up a certification test |
| `current_certification_set` | | the active set per certification/member context |
| `certification_plot` | | plots in a set with their known answers |
| `completed_certifications` | | who has completed which certification |

Passing a certification adds the `psc-certified` role (reconciled in the base controller),
opening cert-required surveys.

## `search_cache`

A cache for the candidate-search feature (the diagnostic-parameter filter over `plots`).
Normally empty between searches; it memoizes expensive result sets keyed by the search
parameters. Safe to truncate.
