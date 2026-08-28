# The database connection

## `Models\Database::getPsrsearchDBO()`

All psrsearch SQL goes through one connection, returned by `Models\Database::getPsrsearchDBO()`.
It builds a `Hubzero\Database\Driver` from the site config keys `psrsearch_dbtype` /
`psrsearch_dbhost` / `psrsearch_dbport` / `psrsearch_dbuser` / `psrsearch_dbpassword` /
`psrsearch_db` / `psrsearch_dbprefix`, caches the instance, and returns it. This is **separate**
from the CMS's `App::get('db')` — see [Design → Architecture](../design/01-architecture.md#two-databases)
for why.

```php
$db = Models\Database::getPsrsearchDBO();
$db->setQuery("SELECT ... WHERE x = ?");   // or ->prepare($sql)->bind([...])
$rows = $db->loadAssocList();
```

The class also supports a **test override** (`setTestOverride()` / `reset()`), used by the
PHPUnit bootstrap to point the same code at an isolated test database (chapter 5). Production
never sets an override.

## Query + bind conventions

The models use two idioms; know both:

```php
// prepared + bound (preferred for anything with parameters)
$db->prepare("SELECT member_id FROM psrsearch_usermap WHERE user_id=? LIMIT 1")
   ->bind(array($user_id));
$id = $db->loadResult();

// setQuery + fetch
$db->setQuery("SELECT ... FROM ... WHERE state=1 GROUP BY category");
$rows = $db->loadAssocList();
```

Fetch helpers: `loadResult()` (one scalar), `loadColumn($i)` (one column as an array),
`loadAssocList()` (rows as assoc arrays), `loadObjectList()`, `execute()` (writes). `bind()`
takes an **array**.

### Pitfalls that have bitten this codebase

These are real bugs that were fixed; don't reintroduce them.

- **Bind takes an array.** `->bind($scalar)` is wrong; use `->bind(array($scalar))`.
- **`loadColumn()` returns an array**, not a scalar. `$n = $db->loadColumn()` then
  `if ($n >= 5)` compares an array to an int — in PHP that's always true. Use `loadResult()`
  for a single value.
- **`loadColumns()` does not exist.** The driver has `loadColumn()` (singular). A call to
  `loadColumns()` is swallowed by `__call` and returns null — silently. (This once made an
  authorization helper always return false.)
- **`setQuery()` is required before a fetch.** Building a `$sql` string and calling
  `loadAssocList()` *without* `setQuery($sql)` runs the driver's *previous* query (or errors).
- **Bind arity must match placeholders.** N `?` placeholders need N bound values, or the driver
  throws. Build the SQL and the `$binds` array together.
- **`WHERE` after `GROUP BY` is invalid.** When appending an optional filter, add it to the base
  `WHERE` (before `GROUP BY`), not after — and mind the leading space when concatenating SQL
  fragments.

### SQL-injection safety (load-bearing)

- **Never interpolate client input into SQL.** Bind it.
- **`ORDER BY` is whitelisted.** DataTables lets the client name a sort column and direction;
  map the column to a known-safe identifier and normalize the direction to `ASC`/`DESC` via the
  `DataTable` helpers — never interpolate the client's column/direction text.
- **Escape LIKE wildcards.** A bound `LIKE ?` still treats `%`/`_` in the value as wildcards;
  escape them (`addcslashes($term, '\\%_')`) so a search term is literal.

## Migrations

Schema changes go in `migrations/` as HubZero migrations, applied through the CMS's migration
runner. The live schema is documented in the [schema manual](../schema/README.md); keep it in
sync when you add or alter a table.
