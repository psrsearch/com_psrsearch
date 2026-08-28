# Administration

This guide is for the people who **run** things: survey owners and managers, team leaders, and
site administrators. It covers the admin console, managing the survey/team/school domain,
approving requests, roles and the ACL, certification sets, and the queue/cron machinery that
keeps the data healthy.

There are three overlapping levels of authority — know which one a given task needs:

| You are… | You can… | Set by |
|----------|----------|--------|
| a **team leader** | manage your team's membership; view your members' activity | `teams_members.leader` |
| a **survey manager/owner** | manage a survey's membership, approve its join/role requests, re-stage its queue | `surveys_members.manager` / `owner` |
| a **site admin** | the admin console: all surveys, teams, schools, impersonation, certification | the psrsearch `admin` role, or HubZero `core.admin`/`core.manage` |

A **survey owner** outranks its managers — a manager cannot demote or remove the owner.

## The chapters

- **[The admin console](01-console.md)** — where the site-admin tools live, and what each panel
  (members, teams, schools, requests, certifications) does.
- **[Teams & schools](02-teams-and-schools.md)** — creating and managing teams and their parent
  schools; team roles.
- **[Requests & approvals](03-requests.md)** — the pending-request queue: join requests and role
  grants, and how to accept, reject, or cancel them.
- **[Queues & cron](04-queues-and-cron.md)** — how the work queue is staged, the nightly cron
  jobs, and the manual "reload" re-stage.
- **[Certification](05-certification.md)** — certification definitions and sets, and the
  `cert_required` gate on surveys.
- **[Operations & troubleshooting](06-operations.md)** — the two databases, common symptoms
  (everyone asked to register, zeroed dashboards, uploads failing) and what they mean, and safe
  data-fix practices.

## A note on authority checks

Every management action re-checks authority server-side — being on the page is not enough. State
changes (deleting a team, approving a request, impersonating, re-staging a queue) are
**POST + CSRF-token** protected, and any action that names a member/survey/team id is
authorized against your relationship to it. This is why, for example, the "reload queue" control
is a button (a form POST) rather than a link, and why you can only view a member you're entitled
to. See the [developer guide](../developer/04-authorization.md) for the enforcement details.
