# Architecture

## A HubZero component

`com_psrsearch` is a component of a [HubZero](https://hubzero.org/) CMS site
(`pulsars.nanograv.org`). It follows the standard HubZero/Joomla-derived MVC layout — models,
site controllers, API controllers, and view templates — dispatched through the CMS's front
controller. What makes it unusual is that almost none of its data lives in the CMS's own
database: the science data (members, teams, surveys, plots, grades) lives in a **separate
MariaDB schema** named `psrsearch`.

The component is deployed as *site code* in the HubZero app overlay: the CMS core is an
upstream, tracked tree, and `com_psrsearch` lives under the site's `app/components/` directory
as its own git repository layered on top. See the [developer guide](../developer/README.md)
for the overlay and deploy details.

## Two databases

There are two logical databases, connected independently:

| Database | Prefix | Holds | Accessed via |
|----------|--------|-------|--------------|
| HubZero CMS | `jos_` | user accounts, ORCID auth links, sessions, forum, profiles | the CMS's default connection (`App::get('db')`) |
| psrsearch | `psrsearch_` | members, teams, surveys, plots, grades, rollups | a dedicated connection from `Models\Database::getPsrsearchDBO()` |

Keeping the science data in its own schema is deliberate:

- **Scale.** `psrsearch_plots` is ~11.6M rows and `psrsearch_viewed_plots` ~5M; these are far
  larger and have very different access patterns than the CMS tables, and are managed
  (loaded, indexed, backed up) on their own schedule.
- **Portability.** The grading data predates and outlives any particular CMS install; the
  separation keeps it loosely coupled to HubZero.
- **Isolation.** A dedicated connection with its own credentials means the two concerns don't
  share a connection pool or a permission surface.

`Models\Database::getPsrsearchDBO()` reads its connection parameters from the CMS config keys
`psrsearch_dbhost` / `psrsearch_db` / `psrsearch_dbuser` / `psrsearch_dbpassword` / …, builds a
`Hubzero\Database\Driver`, and caches it. The two id spaces never mix directly: a HubZero
`user_id` is translated to a psrsearch `member_id` through the [`usermap`](../schema/01-identity-and-membership.md#usermap)
table (see [identity & authorization](02-identity-and-auth.md)).

> **Configuration note.** Because HubZero auto-loads and merges every file in the app's
> `config/` directory, connection settings for this second database must live in the main site
> configuration — **not** in a stray per-file config that would be merged into the live app.
> The test suite's credentials in particular are kept out of the auto-loaded config path for
> exactly this reason (see the [developer guide](../developer/05-testing.md)).

## The request lifecycle

Every site request into the component runs through a common base controller, `site/controllers/base.php`,
before the specific task executes. Its `execute()` establishes the caller's identity and
authority once, so individual tasks can trust `$this->member_id`, `$this->team_id`,
`$this->roles`, and `$this->admin`:

1. **Who are you?** Take the logged-in HubZero `user_id`. Map it to a `member_id` via
   `Usermap::member_id()`. If there is no mapping, the caller is a logged-in HubZero user who
   is not yet a psrsearch member — they are routed to registration (see the
   [domain model](03-domain-model.md#registration-and-linking)).
2. **What are you?** Load the member record, their `roles` (from `members_roles`), their
   `team_id`, and their per-survey and per-team ACLs (`Surveys::surveys_acl()`,
   `Teams::teams_acl()`). Certification status is reconciled here (a member whose status
   warrants it is added to the `psc-certified` role).
3. **Are you an admin?** `$this->admin` is set if the member holds the psrsearch `admin` role
   **or** the HubZero `core.admin`/`core.manage` grant on the component. (Most psrsearch admins
   are *not* HubZero super-users, so both checks matter — the API base honors the same rule.)
4. **Session bookkeeping.** On the first psrsearch page load of a session, an event-log row is
   opened (`EventLog::log`) and its id stashed in the session; subsequent loads update the
   "last seen" time.

From there the specific controller task runs, re-checking authority for anything sensitive
(`Surveys::isAllowed($member_id, $survey_id, 'read'|'grade'|'manage')`, or an explicit
`canViewMember` relationship for cross-member reads). The [identity & authorization](02-identity-and-auth.md)
chapter covers those checks; the CSRF and IDOR hardening that guards state-changing and
cross-member endpoints is described in the [developer guide](../developer/04-authorization.md).

## Front-end and API surfaces

The component presents two surfaces:

- **The site UI** — server-rendered pages (the dashboard, the plot viewer, survey/team pages,
  the admin console) under `site/`. The plot viewer is the heart of it; it renders a candidate
  and its diagnostic charts and posts grades back as a form.
- **The API** — JSON endpoints under `api/`, most of them backing DataTables grids in the UI
  (paginated, server-side sorted/filtered member and plot lists). A subset — the plot-by-id
  and plot-data endpoints — is intentionally public so that Jupyter notebooks running on other
  hosts can fetch candidate data. See [API & integrations](06-api-and-integrations.md).
