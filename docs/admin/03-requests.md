# Requests & approvals

Joining teams and surveys, and being promoted, go through a small **request** workflow. This
chapter is for the people who approve them — team leaders and survey managers/owners (and
admins, who see everything).

## What a request is

A request (`psrsearch_requests`) records that a member wants something that needs approval:

- a **category** — `team`, `survey`, or `role`;
- a **type** — e.g. `member` (join as a grader) or `team_member`;
- the **target** — which team or survey;
- the **requester** — the member;
- a **state** — **pending** (`1`) until someone resolves it, then **resolved** (`0`) with an
  **action** of `accepted`, `rejected`, or `cancelled`.

## Where you see them

- **Team leaders** see their team's pending join requests on the team management page.
- **Survey managers/owners** see their survey's pending requests on the survey management page.
- **Admins** see the whole queue in the console at `/psrsearch/admin/requests`, filterable by
  category.

The queue is read through the typed helpers (`Requests::team_requests()`,
`survey_requests()`, `role_requests()`), each filtered to pending state.

## Resolving a request

For each pending request you can:

- **Accept** — grant the request. The corresponding ACL flag is set: a team join adds the
  `member` flag in `teams_members`; a survey join adds `member`/`team_member` in
  `surveys_members`; a role grant sets that role. The request moves to `state=0`,
  `action=accepted`.
- **Reject** — decline it (`state=0`, `action=rejected`); no access is granted.

A requester can also **cancel** their own pending request (`action=cancelled`).

Each of these is a **token-protected POST** — approving or rejecting is a state change, so it
can't be triggered by a stray link or a cross-site request; you act from the button in the
management UI.

## Who can approve what

Authority is relational, not global:

- a **team leader** approves join requests for *their* team;
- a **survey manager/owner** approves requests for *their* survey, and may promote members
  within it — but a manager **cannot** demote or remove the survey **owner** (the owner
  outranks managers);
- an **admin** can resolve anything.

If a request is stuck, check that the approver actually holds the right standing on that
specific team/survey — a common cause of "my join request was never approved" is that the
intended approver isn't a leader/manager of the right group.
