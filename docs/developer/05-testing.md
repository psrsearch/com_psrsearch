# Testing

The component has a PHPUnit suite (113 tests at time of writing) that runs against an **isolated
test database**, never production. This chapter is how it's wired and how to add to it.

## What's used

- **PHPUnit 10.5** — the copy that already ships with HubZero at `core/vendor/bin/phpunit`; no
  extra dependency to install.
- **A dedicated `psrsearch_test` database** — same schema as production, its own MariaDB user
  with **no** grants on the production `psrsearch` DB.

Run the suite from the component root:

```sh
../../../core/vendor/bin/phpunit --bootstrap tests/bootstrap.php tests/
```

## Layout

```
tests/
├── phpunit.xml              config: bootstrap, Unit/Integration suites, coverage source
├── bootstrap.php            composer autoload + psrsearch autoloader + test-DB override
├── DatabaseTestCase.php     base class for DB tests
├── psrsearch_test.php.dist  sample credentials (copy + edit)
├── psrsearch_test.php       real credentials (gitignored) — lives HERE, next to bootstrap
├── Unit/                    pure-PHP tests (no DB)
└── Integration/             DB-touching tests
```

## The test database override

`bootstrap.php` reads the test credentials and hands them to
`Models\Database::setTestOverride(...)`, so the *same* production code
(`getPsrsearchDBO()`) transparently connects to `psrsearch_test` for the duration of the run.
Two safety nets stop a test ever hitting production:

1. **DB-level isolation** — the `psrsearch_test` MariaDB user has no grants on production. This
   is the real guarantee.
2. **A name guard** — the bootstrap refuses to run if the configured DB name doesn't contain
   `test`.

> **Where the credentials file lives — important.** `tests/psrsearch_test.php` lives **next to
> the bootstrap**, and is gitignored. It must **not** be placed in the app's `config/`
> directory: HubZero auto-loads and merges every file under `config/` into the *live*
> application config, so a `psrsearch_test.php` there would override the production database
> connection for real requests — which once took the whole component down. (The `tests/README.md`
> still describes the old `app/config/` location; the bootstrap now reads `tests/psrsearch_test.php`.
> Follow this manual.)

## `DatabaseTestCase`

Integration tests extend `DatabaseTestCase`, which:

- **truncates every `psrsearch_*` table before each test** (`truncateAll()`), so tests are
  independent and order-free. (Truncation, not a transaction rollback, because the code under
  test opens its own connection — uncommitted rows would be invisible to it.)
- exposes a PDO handle and small helpers — `insertRow($shortName, $cols)`, `row($sql, $params)`,
  `scalar($sql, $params)`, `countRows($shortName, $where, $params)` — for seeding fixtures and
  asserting.
- re-asserts the DB override in `tearDown()` so a later pure-`TestCase` can't fall through to
  the production config path.

Pure logic (no DB) extends PHPUnit's `TestCase` directly and lives in `Unit/`.

## The TDD workflow for a fix

The suite grew mostly from bug fixes, and the workflow is worth following:

1. **Write a characterization test first** that reproduces the bug — seed the minimal rows, call
   the model method, assert the *correct* behavior. Run it; it should **fail** (red) against the
   current code, confirming the test actually catches the bug.
2. **Apply the fix.**
3. **Run the test; it passes** (green). Run the whole suite to confirm nothing regressed.

Examples in the suite: `UnfinishedPlotsSyncTest` (queue threshold), `DataTableOrderTest`
(ORDER BY whitelist), `DatatablePlotsAuthTest` / `ApiMemberListingAuthTest` (the authorization
primitives), `MembersAllSearchTest` (LIKE-wildcard escaping), `SurveysOwnerTest` (owner
hierarchy). Each pins one behavior so a future change can't silently undo it.

## Things that don't fit PHPUnit

- **Front-end JS** (the plot viewer, the DataTables glue) has no PHP test path. Verify it by
  driving the live grade page with a headless browser (Playwright/Chromium) using a saved
  authenticated session, and by `node --check` on the changed files.
- **The full login/registration flow** (ORCID) is exercised the same way — a headless browser
  against the live site — because it spans the CMS auth plugins, not just this component.
