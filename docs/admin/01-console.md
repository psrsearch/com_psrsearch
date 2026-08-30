# The admin console

The admin console is the site-admin surface, under `/psrsearch/admin`. It is available to
members with the psrsearch **`admin`** role (or a HubZero `core.admin`/`core.manage` grant on
the component — the two are checked independently, and most psrsearch admins are *not* HubZero
super-users).

## The panels

| Panel | Path | What it does |
|-------|------|--------------|
| **Dashboard** | `/psrsearch/admin` | at-a-glance overview: totals, pending-request callout, activity trends, recent members/changes |
| **Members** | `/psrsearch/admin/members` | the full member directory (name, email, type, roles), with impersonation and per-member drill-down/edit |
| **Teams** | `/psrsearch/admin/teams` | all teams, with school, owner and member counts; per-team page to edit, and add/remove members |
| **Schools** | `/psrsearch/admin/schools` | all schools, with member and team counts; create, edit, delete, and manage a school's members and teams |
| **Requests** | `/psrsearch/admin/requests` | the pending join/role request queue (see [requests](03-requests.md)) |
| **Trainings** | `/psrsearch/admin/trainings` | training/certification ladders, content and member scores (see [certification](05-certification.md)) |

## The `.cadmin` design system

The console's panels share one look and one interaction model, defined in
`site/assets/css/admin-modern.css` (the `.cadmin-*` classes). Every list panel — members,
teams, schools — is built the same way, and it is worth knowing the pattern once:

- **Server-rendered, paged lists** (50 rows/page). The list is real HTML from the controller,
  not an AJAX grid — this replaced the earlier client-side DataTables directory. Paging is
  `?page=`.
- **Filter as you type.** A single search box reloads the list with `?q=`, debounced; the
  filtering happens in SQL, so it works across all pages, not just the visible one.
- **Sortable columns.** Column headers sort server-side via `?sort=&dir=` (e.g. schools by
  name, id, member count, or team count).
- **A detail page with an overview → Edit toggle.** Clicking an item opens its page, which
  shows a read-only summary and reveals an edit form on demand; "search-to-add" pickers
  (add a member, add a team) cancel on ×, Esc, or click-away.
- **Audit fields.** Where a record carries `created`/`modified`/`created_by`/`modified_by`
  (schools, teams, trainings), the detail page shows them — resolved to member names — but
  only the fields that are set.

Sorting and filtering are whitelisted and bound server-side (a `$sortColumns` map to safe
`ORDER BY` expressions, bound `LIKE` for the filter), the same discipline as the
[DataTables endpoints](../developer/03-datatables-api.md).

## Dashboard

The landing page at `/psrsearch/admin` is an at-a-glance overview, not just a menu:

- **KPI cards** — total members (and how many are certified), teams, schools, trainings, and
  the count of pending requests — each a link into that panel.
- **A pending-requests callout** — a prominent banner when requests are waiting (and a
  "you're all caught up" state when none are), linking straight to the [requests](03-requests.md)
  queue.
- **Activity trends** — plots graded in the last 7 and 30 days, and new requests in the last 30.
  These read the columns that actually carry live data: `viewed_plots.created` and
  `requests.created`. (Certification-completion dates are historically unpopulated and members
  have no signup timestamp, so those can't drive a trend — hence the plots/requests basis.)
- **Recent activity feeds** — the newest members, and recently created/edited schools and teams
  (from the audit fields).

## Members panel

The members list is a server-rendered, paged directory of the whole membership — filter-as-you-type
and sortable by name, id, type, email, or username — showing each member's name, email, type, and
roles. (It uses a `LEFT JOIN` to the roles table so a member with no roles still appears.) From
here an admin can:

- **drill into a member** — open their profile page to view and **edit** their details (name,
  member type, activation) and their roles; the details and roles forms are saved separately so
  editing one never clobbers the other;
- **impersonate** — act as that member for the rest of the session, to reproduce what they see.
  Impersonation is a token-protected action with an explicit **Stop Impersonating** control;
  use it to diagnose "it doesn't work for this student" reports, then stop.

Because this list exposes member emails (and many members are minors), the endpoint behind it is
restricted to admins.

## Teams panel

Lists every team with its school, owner, and member count — filterable and sortable (by name,
id, member count, or school). Each team opens a **detail page** where an admin can edit the
team's fields, see its audit trail (who created/last-edited it), and **add or remove members**
through a search-to-add picker. A team can also be **deleted** — allowed only when it is
effectively empty (no graded activity and at most a token membership), to avoid orphaning work.
Every change is a token-protected POST.

## Schools panel

Lists schools with their member and team counts, and inline pills of a school's most recent
teams — filterable and sortable (by name, id, member count, or team count). The member count
links to that school's members; the team count and pills link to its teams. An admin can:

- **create** a school (name + address);
- open a school's **detail page** to edit it, see its audit trail, and manage its **members**
  and **teams** — add or remove members, and move teams into the school — via search-to-add
  pickers;
- **delete** a school — refused while any member or team still depends on it.

Schools are the parent org of teams, so deleting one is only appropriate when nothing references
it. All mutations are token-protected POSTs.

## What belongs to survey/team managers instead

The console is site-admin scope. Day-to-day management of a *particular* survey or team —
approving its join requests, promoting its members, re-staging its queue — is done by that
survey's manager/owner or the team's leader from the **survey** and **team** pages, not the
admin console. Those flows are covered in [teams & schools](02-teams-and-schools.md) and
[requests](03-requests.md).
