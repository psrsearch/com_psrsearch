# Identity & membership

The people side of the schema: who a grader is (`members`, `members_roles`, `usermap`), the
organizations they belong to (`schools`, `teams`, `teams_members`), and the corpora they grade
(`surveys`, `surveys_members`, `surveys_teams`).

## `members`

One row per grader. `member_id` is the internal identity used everywhere else in the schema;
the link to the HubZero account is via [`usermap`](#usermap).

| Column | Type | Notes |
|--------|------|-------|
| `member_id` | int, **PK** | internal grader id |
| `user_name` | varchar(45) | login-style name, ORCID-derived (`u0000_0001_…`) |
| `email` | varchar(100) | contact email (may be absent — ORCID doesn't always expose one) |
| `member_type` | int | `1` admin · `2` astronomer · `3` student · `4` teacher · `5` mentor |
| `lastname` | varchar(45) | |
| `firstname` | varchar(45) | |
| `school_id` | int | → `schools.school_id` |
| `rank` | int | ordering/experience rank |
| `activated` | tinyint(1) | account activated |
| `status` | int | member status; drives certified-role reconciliation |
| `certified`, `plots` | int | cached convenience counters |
| `sub_test1`, `sub_test2`, `_team_id`, `dupe`, `mapped` | int | legacy/maintenance columns |

Indexed on `school_id` (`ndx_school_id`) so the admin schools list can count a
school's members without a full scan of the 8k-row table — see
[Operations → performance](../admin/06-operations.md#admin-list-performance).

## `members_roles`

A member's coarse roles — one row per role held. Composite primary key `(member_id, role)`.

| Column | Type | Notes |
|--------|------|-------|
| `member_id` | int, **PK** | → `members.member_id` |
| `role` | varchar(25), **PK** | `member`, `admin`, `psc-certified`, `student`, `educator`, … |

`Roles::in_role($member_id, $role)` tests membership; `admin` grants the psrsearch console (and
is distinct from a HubZero super-user). See [Design → Identity](../design/02-identity-and-auth.md#roles).

## `usermap`

The one-to-one bridge between a HubZero user and a psrsearch member.

| Column | Type | Notes |
|--------|------|-------|
| `user_id` | int, **PK** | HubZero `jos_users.id` |
| `member_id` | int | → `members.member_id` |

A logged-in HubZero user with no `usermap` row is not yet a member and is routed to
registration. This indirection is deliberate — see
[Design → Identity](../design/02-identity-and-auth.md#the-usermap-bridge).

## `schools`

The parent organization of a team.

| Column | Type | Notes |
|--------|------|-------|
| `school_id` | int, **PK** | |
| `schoolname` | varchar(45), UNIQUE | |
| `address` | varchar(45) | |
| `created` / `modified` | datetime | audit — when the school was created / last edited |
| `created_by` / `modified_by` | int | member id who created / last edited it (shown, resolved to a name, in the admin school page) |

## `teams`

A working group that grades together, belonging to one school.

| Column | Type | Notes |
|--------|------|-------|
| `team_id` | int, **PK** | |
| `school_id` | int | → `schools.school_id` |
| `owner` | int | owning `member_id` |
| `alias` | varchar(64), UNIQUE | url-safe id |
| `team_name` | varchar(45), UNIQUE | display name |
| `description` | text | |
| `join_policy` | int | whether members may self-join |
| `discoverability` | int | whether the team is listed/browsable |
| `plots` | int | cached graded-plot counter |
| `created` / `modified` | datetime | audit — when the team was created / last edited |
| `created_by` / `modified_by` | int | member id who created / last edited it (shown, resolved to a name, in the admin team page) |

Indexed on `school_id` (`ndx_school_id`) so the admin schools list can count and
list a school's teams without a full scan — see
[Operations → performance](../admin/06-operations.md#admin-list-performance).

## `teams_members`

Team membership, one row per `(team, member)`, with the role flags.

| Column | Type | Notes |
|--------|------|-------|
| `id` | int, **PK** | |
| `member_id` | int | → `members.member_id` |
| `team_id` | int | → `teams.team_id` |
| `leader` | tinyint(1) | team leader (may manage the team, view members' activity) |
| `mentor` | int | mentor (may view members' activity) |
| `member` | int | ordinary team member |

`Teams::canViewMember($viewer, $target)` returns true when `$viewer` is a `leader`/`mentor` of a
team `$target` belongs to — the relationship that authorizes viewing another member's data.

Besides the `(member_id, team_id)` unique key, this table is indexed on `team_id`
alone (`ndx_team_id`) so counting/listing a team's members is a lookup, not a
scan — the composite key can't serve a `team_id`-only lookup (`team_id` is its
second column). See [Operations → performance](../admin/06-operations.md#admin-list-performance).

## `surveys`

A named corpus of candidate plots plus its grading policy.

| Column | Type | Notes |
|--------|------|-------|
| `survey_id` | int, **PK** | |
| `alias` | varchar(100), UNIQUE | url-safe id (`AO327`, `gbt350`) |
| `title` | varchar(100) | display name |
| `description` | text | |
| `public`, `hidden`, `archived` | int | visibility |
| `grade_nmembers` | tinyint | **weighted-vote threshold to finish a plot** (default 5) |
| `grade_nteams` | tinyint | team-count parameter |
| `grade_expweight` | float | experience-weighting parameter |
| `cert_required` | int | `1` ⇒ grader must hold `psc-certified` |
| `exp_default` | int | default experience level |
| `exp_numplots`, `exp_numplots_grants`, `exp_cert_grants`, `exp_teamleader_grants` | int | experience-grant policy |
| `exp_periodicity`, `exp_singlepulse`, `exp_expertview` | int | expert-mode toggles |
| `join_policy`, `discoverability` | int | joining / listing |

## `surveys_members`

A member's per-survey standing — the ACL that [`Surveys::isAllowed`](../design/02-identity-and-auth.md#the-survey--team-acl)
resolves.

| Column | Type | Notes |
|--------|------|-------|
| `id` | int, **PK** | |
| `survey_id` | int | → `surveys.survey_id` |
| `member_id` | int | → `members.member_id` |
| `owner` | int | survey owner (outranks managers; cannot be demoted by a manager) |
| `manager` | int | survey manager |
| `member` | int | joined the survey directly |
| `team_member` | int | in the survey by virtue of their team joining it |
| `experience`, `expertmode`, `exp_leveloverride` | int | per-member experience/expert state |
| `nplots` | int | cached graded-plot counter |
| `created` / `created_by` / `modified` / `modified_by` | | audit |

`Surveys::canViewMember($viewer, $target)` returns true when `$viewer` is an `owner`/`manager`
of a survey `$target` belongs to.

## `surveys_teams`

Which teams have joined which surveys.

| Column | Type | Notes |
|--------|------|-------|
| `id` | int, **PK** | |
| `survey_id` | int | → `surveys.survey_id` |
| `team_id` | int | → `teams.team_id` |
| `created` / `created_by` / `modified` / `modified_by` | | audit |
