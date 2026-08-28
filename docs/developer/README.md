# Developer guide

This guide is for **contributors** to `com_psrsearch` — the code layout, the conventions, the
gotchas, and how to test and ship a change. It assumes the architecture from the
[design](../design/README.md) manual and the tables from the [schema](../schema/README.md).

## Component layout

```
com_psrsearch/
├── models/            domain logic + all SQL (Surveys, Teams, Members, Plots, ViewedPlots, …)
├── site/
│   ├── controllers/   server-rendered site tasks (base, dashboard, plots, surveys, teams, admin, …)
│   ├── views/         view templates (the plot viewer, dashboards, admin console)
│   ├── assets/js/     front-end JS (psrplots.js, plots_view.js, the *_view.js DataTables glue)
│   └── router.php     site URL routing
├── api/
│   ├── controllers/   JSON API tasks (datatablev1_0, membersv1_0, plotsv1_0, viewedplotsv1_0, …)
│   └── router.php     API URL routing
├── helpers/           Html/Mail/session helpers, PsrsearchLog
├── migrations/        schema migrations
├── config/            component config
├── tests/             PHPUnit suite (see chapter 5)
└── docs/, gh-pages/   this documentation and its site generator
```

The component is deployed as **site code in the HubZero app overlay**: the CMS core is a
separate, tracked upstream tree, and `com_psrsearch` is its own git repository layered in under
the site's `app/components/`. Your changes live in this repo; the CMS core is updated
separately. See [chapter 6](06-overlay-and-deploy.md).

## The chapters

- **[Models & the request flow](01-models-and-flow.md)** — how a request moves through router →
  controller → model, the `base.php` controllers that set up identity, and where the SQL lives.
- **[The database connection](02-database.md)** — `Models\Database::getPsrsearchDBO()`, the
  separate connection, and the query/bind conventions (and their pitfalls).
- **[The DataTables API](03-datatables-api.md)** — the server-side DataTables protocol the API
  speaks, and how to add or change a grid endpoint safely.
- **[Authorization & hardening](04-authorization.md)** — the ACL primitives, the CSRF and IDOR
  rules every state-changing or cross-member endpoint must follow, and the public-by-design
  exceptions.
- **[Testing](05-testing.md)** — the PHPUnit framework, the isolated test database, the
  `DatabaseTestCase` base, and the TDD workflow used for fixes.
- **[The app overlay & deploy](06-overlay-and-deploy.md)** — the two-repo structure, the
  remotes, and how a change reaches the live site.

## Conventions in one screen

- **All SQL lives in `models/`.** Controllers orchestrate; models query. A controller should
  not contain raw SQL.
- **Bind, don't interpolate.** User input goes through `->bind(array(...))`, never string
  concatenation. `ORDER BY` columns/directions are whitelisted, LIKE wildcards escaped. (This
  is load-bearing — it's where the SQLi fixes went.)
- **Two id spaces.** HubZero `user_id` vs. psrsearch `member_id`, bridged only by `Usermap`.
  Never conflate them.
- **Authorize by relationship.** Anything that takes a `survey_id`/`team_id`/`member_id` from
  the client must be gated by `Surveys::isAllowed` / `canViewMember` / team membership — not
  just "is logged in."
- **State changes are POST + CSRF token.** Never a GET side-effect.
- **Caches are derivable.** `unfinished_plots`, the rollups, `finished_plots`, `plots_tranche`,
  `search_cache` are all rebuildable from ground truth by the cron/autoselector.
- **Test what you change.** New or changed model logic gets a characterization test against the
  isolated test DB (chapter 5).
