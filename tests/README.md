# com_psrsearch tests

PHPUnit test suite for the psrsearch component. Uses the PHPUnit 10.5 that
already ships with hubzero-cms (`core/vendor/bin/phpunit`) — no extra
dependencies.

## What's here

```
tests/
├── phpunit.xml                       PHPUnit config (bootstrap, testsuites, source)
├── bootstrap.php                     Loads composer autoload, wires the psrsearch
│                                     autoloader, and hands test DB creds to
│                                     Models\Database via setTestOverride()
├── DatabaseTestCase.php              Base class for DB-touching tests:
│                                     truncateAll() before each test, PDO handle
│                                     for fixtures, safety guards on the DB name
├── psrsearch_test.php.dist           Sample config; copy to
│                                     app/config/psrsearch_test.php and edit
├── Unit/                             Pure-PHP tests (no DB)
└── Integration/                      DB-touching tests
```

## One-time setup

1. **Create the test database and user** (MariaDB/MySQL as root):
   ```sql
   CREATE DATABASE psrsearch_test CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   CREATE USER 'psrsearch_test'@'localhost' IDENTIFIED BY 'CHANGE_ME';
   GRANT ALL PRIVILEGES ON psrsearch_test.* TO 'psrsearch_test'@'localhost';
   FLUSH PRIVILEGES;
   ```
   The test user must have **no** grants on the production `psrsearch` DB —
   the belt-and-suspenders guard in `bootstrap.php` refuses to run against a
   DB whose name doesn't contain "test", but the DB-level isolation is your
   real safety net.

2. **Load the schema**:
   ```
   mysql psrsearch_test < ../my_schema.sql
   ```

3. **Copy the sample config**:
   ```
   cp psrsearch_test.php.dist ../../../config/psrsearch_test.php
   ```
   Then edit that file to set the password you chose in step 1.
   `app/config/` is gitignored, so the file will not accidentally land in a
   commit.

## Running

From the repo root of hubzero-cms (i.e., `/var/www/pulsars`):

```
cd core
vendor/bin/phpunit --configuration ../app/components/com_psrsearch/tests/phpunit.xml
```

Or by suite:

```
vendor/bin/phpunit --configuration ../app/components/com_psrsearch/tests/phpunit.xml --testsuite Unit
vendor/bin/phpunit --configuration ../app/components/com_psrsearch/tests/phpunit.xml --testsuite Integration
```

Add `--testdox` for a readable test-by-test summary.

## What the tests cover today

- **Bootstrap smoke** — the framework and DB isolation guards work.
- **Rollup baseline** — cron `ViewedPlots::rollupSurveyTotals()` computes the
  right per-plot counts from ground truth (plot_count, finished_count,
  view_count, and the five verdict counters).
- **View-count incremental** — `ViewedPlots::viewed_plots_record_grade()`
  keeps `view_count` in step: +1 on new grade, no change on regrade, −1 on
  ungrade, clamped at 0.
- **Consensus incremental** — `FinishedPlots::finished_plots_viewed_plots_sync()`
  adjusts the verdict counters when a plot's consensus transitions.
- **Finished-count incremental** — `Plots::plots_viewed_plots_sync()` bumps
  `finished_count` on data_type transitions.
- **Cross-check invariant** — cron and incrementals agree on every column,
  every scenario. Cron is the authoritative safety net; incrementals keep the
  rollup live between cron ticks.

## Adding tests

- Unit tests extend `PHPUnit\Framework\TestCase`.
- DB tests extend `Components\Psrsearch\Tests\DatabaseTestCase`. The base
  class truncates every `psrsearch_*` table in `setUp()`, then your test
  inserts the minimal fixture it needs with `$this->insertRow('<table>', […])`.

The convention is: write a failing test that pins the desired behaviour first,
then make it pass. When adding a new invariant that both an incremental writer
and the cron are supposed to satisfy, add a test that exercises both writers
and asserts they arrive at the same rollup values.
