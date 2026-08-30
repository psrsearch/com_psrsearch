# The DataTables API

Most API endpoints back [DataTables](https://datatables.net/) grids in the UI. They speak the
**server-side** protocol: the browser asks for one page of rows and the server does the sorting,
filtering, and pagination in SQL. This chapter is how to add or change one safely.

## The protocol

A DataTables server-side request sends (as query params):

| Param | Meaning |
|-------|---------|
| `draw` | an opaque sequence number; echo it back unchanged |
| `start`, `length` | pagination offset and page size |
| `columns[i][data]`, `columns[i][name]` | the columns, in order |
| `order[i][column]`, `order[i][dir]` | which column(s) to sort by and the direction |
| `search[value]` | the global search box text |

The response is JSON: `{ draw, recordsTotal, recordsFiltered, data: [ ...rows ] }`.

## The endpoints

| Endpoint | Backs | Model call |
|----------|-------|-----------|
| `api/psrsearch/datatable/plots` | survey/team/activity plot grids | `DataTable::plots()` |
| `api/psrsearch/datatable/search` | the diagnostic-parameter search results | `Search` |
| `api/psrsearch/members/list` | *(legacy)* the old admin member directory | `Members::membersList()` |
| `api/psrsearch/surveys/<id>/members` | a survey's member roster | `Surveys::members()` |

> **The admin console lists no longer use DataTables.** The members, teams, and schools admin
> panels were rebuilt as **server-rendered** paged/filtered/sortable lists (the `.cadmin` pattern
> — see [Admin → console](../admin/01-console.md#the-cadmin-design-system)); the controller emits
> the HTML and does the paging/sort/filter in SQL directly, so there is no AJAX grid on those
> pages. The `members/list` endpoint above still exists in the API, but nothing in the admin UI
> calls it now. New admin lists should follow the server-rendered pattern, not add a DataTable.

The `DataTable` model holds the shared server-side helpers — building the `LIMIT`, translating
`order[]` into a safe `ORDER BY`, applying `search[value]`.

## Adding or changing a grid — the checklist

1. **Whitelist the sort.** Translate `order[i][column]` → a known-safe column name and
   `order[i][dir]` → `ASC`/`DESC` through the `DataTable` helpers. Never interpolate the client's
   column or direction string into SQL. (Unwhitelisted `ORDER BY` was a real SQLi hole here.)
2. **Bind the search.** Put `search[value]` into a bound `LIKE ?`, and escape its wildcards
   (`addcslashes($term, '\\%_')`) so `%` doesn't match everything.
3. **Authorize the filters.** If the endpoint accepts `survey_id` / `team_id` / `member_id`,
   gate each one — this is not optional:
   - `survey_id` → `Surveys::isAllowed($this->member_id, $survey_id, 'read')` (or admin);
   - `member_id` → self, or admin, or `Teams::canViewMember` / `Surveys::canViewMember`;
   - `team_id` → membership in that team (`Teams::teams_acl`), or admin.
   Without these, the grid is an IDOR — a member can read another survey/team/member's data by
   editing an id. (This was fixed across `datatable/plots` and `viewedplots/totalsByMonth`.)
4. **Restrict PII endpoints.** Anything returning member emails (the member directory, a survey
   roster) is admin- or manager-only, not "any logged-in member." Many members are minors.
5. **Echo `draw`, count correctly.** Return `recordsTotal` (unfiltered) and `recordsFiltered`
   (after search) so paging works.
6. **GET for reads only.** These are reads, so GET is fine — but any *state-changing* API task
   (e.g. skip, which marks a queue row) must be POST + CSRF token; see
   [authorization](04-authorization.md).

## The public plot endpoints — leave them public

`api/psrsearch/plots/...` and the plot-data endpoints are **intentionally unauthenticated** so
Jupyter notebooks on other hosts can fetch candidate data by id. Don't add an auth check to
those — it's a documented integration point (see
[Design → API & integrations](../design/06-api-and-integrations.md#intentionally-public-plot-endpoints)).
They expose candidate science data only, never member PII.

## Front-end glue

The grids are wired in `site/assets/js/*_view.js` (e.g. `survey_view.js`, `teams_view.js`,
`activity_view.js`), which configure a DataTable with `serverSide: true` and the `ajax.url`
pointing at the endpoint, passing the relevant `survey_id`/`team_id`/`member_id`. When you
change an endpoint's params, update its `*_view.js` caller to match.
