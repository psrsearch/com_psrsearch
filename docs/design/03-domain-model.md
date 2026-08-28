# The domain model

The people-and-work side of the system is four entities — **members**, **teams**, **schools**,
**surveys** — plus a **request** flow that mediates joining and role changes.

## Members, teams, schools

```
  school ──< team ──< team member (member + flags: leader / mentor / member)
                            │
                            └──► member ──(usermap)──► HubZero user
```

- A **school** (`psrsearch_schools`) is the parent organization of a team — a university,
  a high school, an institution. Minimal: an id, a name, an address. A team belongs to exactly
  one school.
- A **team** (`psrsearch_teams`) is the working group that actually grades together — a
  classroom, a club, a research group. It has an `owner`, an `alias` and display name, a
  `join_policy` and `discoverability` (whether members may self-join and whether the team is
  listed). Membership is `psrsearch_teams_members`, one row per `(team, member)` carrying the
  `leader` / `mentor` / `member` flags.
- A **member** (`psrsearch_members`) is a grader: name, email, `member_type` (student, teacher,
  mentor, astronomer, admin — see below), a `school_id`, and status flags. The member is linked
  to a HubZero user via [`usermap`](02-identity-and-auth.md#the-usermap-bridge).

`member_type` is a small enumeration (`1` admin, `2` astronomer, `3` student, `4` teacher,
`5` mentor); `Members::to_member_type()` / `to_member_type_id()` convert between the code and
the name.

## Surveys

A **survey** (`psrsearch_surveys`) is a named corpus of candidate plots to be graded — for
example `AO327`, `gbt350`, `gbt820`. It carries the grading policy for its plots:

- `grade_nmembers` — the weighted-vote threshold at which a plot is considered *finished*
  (its default is 5).
- `grade_nteams`, `grade_expweight` — team-count and experience-weighting parameters.
- `cert_required` — whether a grader must hold `psc-certified` to view/grade this survey.
- a family of `exp_*` fields — the experience/expert-mode policy (default level, plot-count
  grants, single-pulse and expert-view toggles).
- `public`, `hidden`, `archived`, `join_policy`, `discoverability` — visibility and joining.

Teams join surveys through `psrsearch_surveys_teams` (a `(survey, team)` link), and individual
members gain per-survey standing through `psrsearch_surveys_members` — the `owner` / `manager` /
`member` / `team_member` ACL flags described in [identity & authorization](02-identity-and-auth.md#the-survey--team-acl).
The distinction between `member` and `team_member` is whether the member joined the survey
directly or by virtue of their team having joined it.

## Registration and linking

A logged-in HubZero user becomes a psrsearch member by **registering**. The site's registration
controller offers two roles up front — **Team Member** (join an existing team) and **Team
Leader** (create and lead a team) — and, for students and teachers, a school/team selection.
Completing it:

1. creates the `psrsearch_members` row (name, email, member_type, school), and
2. creates the `psrsearch_usermap` link from the HubZero `user_id` to the new `member_id`.

If a matching member already exists (e.g. imported ahead of time, or a returning person), the
flow instead *links* the HubZero account to that existing member record rather than creating a
duplicate. Because the base controller routes any logged-in-but-unmapped user to registration,
a broken `usermap` link presents as "everyone is asked to register" — a symptom worth
recognizing (it was, once, the signature of the component being pointed at the wrong database).

## Requests: joining and role changes

Changes that need approval are **requests** (`psrsearch_requests`), a small generic workflow
used for joining teams and surveys and for role grants. A request has:

- a **category** (`role`, `survey`, `team`) and a **type** (e.g. `member`, `team_member`),
- a **target_id** (the survey or team it concerns) and the **member_id** making it,
- a **state**: `1` = pending, `0` = resolved, with an **action** recording the resolution
  (`accepted`, `rejected`, `cancelled`).

A member asks to join a team or survey, or to be promoted; the request sits `state=1` until a
manager/owner (or team leader) approves or rejects it, at which point it moves to `state=0`
with the action recorded and the corresponding ACL flag granted. The admin console and the
survey/team management pages surface the pending queue; see the
[administration guide](../admin/03-requests.md). The typed helpers
`Requests::team_requests()`, `survey_requests()`, `role_requests()` read the queue filtered by
category and state.
