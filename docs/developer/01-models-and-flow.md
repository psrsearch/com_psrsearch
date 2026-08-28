# Models & the request flow

## Router → controller → model

A request flows through three layers:

1. **Router** (`site/router.php` or `api/router.php`) — parses the pretty URL into a
   `controller` + `task` (+ ids). E.g. `/psrsearch/surveys/AO327/manage` → controller `surveys`,
   task `manage`, `survey=AO327`; `/api/psrsearch/datatable/plots` → controller `datatable`,
   task `plots`.
2. **Controller** (`site/controllers/*.php`, `api/controllers/*.php`) — orchestrates: checks
   authority, reads request params, calls models, renders a view (site) or sends JSON (API).
3. **Model** (`models/*.php`) — the domain logic and **all** the SQL. Controllers never contain
   raw SQL.

## The base controllers

Both surfaces have a `base.php` that every controller extends, and whose `execute()` (site) or
constructor (API) runs first to establish identity and authority. After it runs, a task can
trust:

| Property | Meaning |
|----------|---------|
| `$this->user_id` | HubZero user id |
| `$this->member_id` | psrsearch member id (via `Usermap`; `0` if unmapped) |
| `$this->team_id` | the member's team |
| `$this->roles` | their roles (from `members_roles`) |
| `$this->admin` | psrsearch `admin` role **or** HubZero `core.admin`/`core.manage` |
| `$this->member` | the loaded member record |

On the **site**, `base.php` also routes an unmapped user to registration, reconciles the
`psc-certified` role from member status, and opens/updates the session's event-log row. On the
**API**, `base.php` does the same identity/admin resolution (including honoring the psrsearch
`admin` role, not just the HubZero grant) but throws `401`/`403`/`405` instead of redirecting.

Because identity is resolved centrally, a task's job is just to re-check the *specific* authority
it needs and do the work.

## The models

One model per domain concept; the important ones:

| Model | Responsibility |
|-------|----------------|
| `Database` | the psrsearch DB connection (chapter 2) |
| `Usermap` | HubZero user ↔ psrsearch member bridge |
| `Members`, `Roles`, `Schools`, `Teams`, `Surveys` | the identity/membership domain + the ACL (`Surveys::isAllowed`, `canViewMember`, `Teams::teams_acl`) |
| `Plots` | candidate plots; the autoselector (`stage_unfinished_plots`) |
| `ViewedPlots` | votes; the incremental rollup writers + `rollupSurveyTotals` recompute |
| `FinishedPlots` | consensus finalization |
| `UnfinishedPlots` | the work queue |
| `PlotsTranche` | the per-member serialized queue slice (implements `ArrayAccess`/`Countable`) |
| `Search` | the diagnostic-parameter candidate search (`Search::search()`) |
| `Requests` | the join/role approval workflow |
| `EventLog` | session/activity logging |
| `DataTable` | shared DataTables server-side query helpers (ordering whitelist, etc.) |

Models are largely **static-method** classes over the shared DB connection — e.g.
`Surveys::isAllowed($member_id, $survey_id, $action)`, `Plots::stage_unfinished_plots($survey_id, $total)`.
They return plain arrays/objects, not ORM entities.

## Where to put a change

- **New query or domain rule** → the relevant model. If it's a new concept, a new model.
- **New page or task** → a controller task + a view; add its route to `router.php`.
- **New API grid** → an API controller task using the `DataTable`/model helpers (chapter 3);
  add its route to `api/router.php`.
- **Front-end behavior** → `site/assets/js/`. The plot viewer is `psrplots.js` +
  `plots_view.js`; the DataTables grids are wired in the `*_view.js` files.

Match the surrounding code's style — these models predate modern PHP conventions in places; keep
diffs minimal and idiomatic to the file you're editing.
