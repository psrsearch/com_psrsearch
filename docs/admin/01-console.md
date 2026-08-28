# The admin console

The admin console is the site-admin surface, under `/psrsearch/admin`. It is available to
members with the psrsearch **`admin`** role (or a HubZero `core.admin`/`core.manage` grant on
the component — the two are checked independently, and most psrsearch admins are *not* HubZero
super-users).

## The panels

| Panel | Path | What it does |
|-------|------|--------------|
| **Dashboard** | `/psrsearch/admin` | overview and entry point |
| **Members** | `/psrsearch/admin/members` | the full member directory (name, email, roles), with impersonation and per-member drill-down |
| **Teams** | `/psrsearch/admin/teams` | all teams, with weekly/monthly activity and member counts; delete empty teams |
| **Schools** | `/psrsearch/admin/schools` | all schools; delete unused ones |
| **Requests** | `/psrsearch/admin/requests` | the pending join/role request queue (see [requests](03-requests.md)) |
| **Certifications** | the certification panels | certification definitions and sets (see [certification](05-certification.md)) |

## Members panel

The members table is a server-side DataTables grid over the whole member directory — searchable
and paginated — showing each member's name, email, and roles. From here an admin can:

- **drill into a member** — view their profile and per-survey/among-teams standing;
- **impersonate** — act as that member for the rest of the session, to reproduce what they see.
  Impersonation is a token-protected action with an explicit **Stop Impersonating** control on
  this page; use it to diagnose "it doesn't work for this student" reports, then stop.

Because this list exposes member emails (and many members are minors), the endpoint behind it is
restricted to admins.

## Teams panel

Lists every team with its school, its member count, and its recent grading activity (this week
/ this month). The main management action here is **deleting a team** — allowed only when the
team is effectively empty (no graded activity and at most a token membership), to avoid orphaning
work. Deletion is a token-protected POST.

## Schools panel

Lists schools and lets an admin **delete** an unused one (token-protected). Schools are the
parent org of teams; deleting a school is only appropriate when no teams depend on it.

## What belongs to survey/team managers instead

The console is site-admin scope. Day-to-day management of a *particular* survey or team —
approving its join requests, promoting its members, re-staging its queue — is done by that
survey's manager/owner or the team's leader from the **survey** and **team** pages, not the
admin console. Those flows are covered in [teams & schools](02-teams-and-schools.md) and
[requests](03-requests.md).
