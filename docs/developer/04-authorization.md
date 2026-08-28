# Authorization & hardening

Authorization here is **relational** — it depends on the caller's standing in a specific survey
or team, not a global role — and it must be re-checked on every sensitive action. This chapter
is the rules a contributor has to follow, and the primitives to do it with.

## The primitives

All in the identity/membership models, all usable from both site and API controllers:

```php
Roles::in_role($member_id, 'admin')                         // coarse role test
Surveys::isAllowed($member_id, $survey_id, $action)         // read | grade | search | create | update | delete | manage
Teams::teams_acl($member_id)                                // [team_id => {member,mentor,leader}] the member is in
Surveys::surveys_acl($member_id)                            // per-survey {owner,manager,member,team_member}
Teams::canViewMember($viewer, $target)                      // viewer is mentor/leader of a team target is in
Surveys::canViewMember($viewer, $target)                    // viewer is owner/manager of a survey target is in
Surveys::owner($survey_id)                                  // the survey's owner member_id
```

`$this->admin` (set by `base.php`) short-circuits all of these: an admin may do anything. An
admin is the psrsearch `admin` role **or** a HubZero `core.admin`/`core.manage` grant — check
both (the API base does).

## Rule 1 — authorize every client-supplied id

If a task takes a `survey_id`, `team_id`, or `member_id` from the request, it must verify the
caller is entitled to it. "Logged in" is not authorization.

```php
// survey data
if (!$this->admin && !Surveys::isAllowed($this->member_id, $survey_id, 'read')) { /* 403 */ }

// another member's data (activity, grade history, monthly totals)
if ($member_id != $this->member_id && !$this->admin
    && !Teams::canViewMember($this->member_id, $member_id)
    && !Surveys::canViewMember($this->member_id, $member_id)) { /* 403 */ }

// a team's data
if (!$this->admin && !array_key_exists($team_id, Teams::teams_acl($this->member_id))) { /* 403 */ }
```

This exact pattern is used in `activity.php`, `surveys.php` (member plots), `datatable/plots`,
and `viewedplots/totalsByMonth`. Omitting it is an **IDOR** — the class of bug where changing an
id in a URL exposes someone else's data. Several were fixed here; match the established rule.

## Rule 2 — state changes are POST + CSRF token

Anything that writes — deleting a team/school, approving/rejecting/cancelling a request,
impersonating, re-staging a survey queue, skipping a plot, creating a forum post — must:

- require `POST` (reject other methods), and
- validate the CSRF token: `Request::checkToken()` in the controller, with the view rendering
  `Html::input('token')` in the form (or the `hz-form-token` meta pair for a JS/`fetch` POST).

A GET side-effect is exploitable by a cross-site `<img src="...">` or a crawler. This is why the
survey "reload," the admin "impersonate," the forum "post," and the survey cancel/leave actions
are all POST forms, not links — each was a GET hole that was closed.

`Request::checkToken()` aborts with `403 JINVALID_TOKEN` on a missing/wrong token. (HubZero
renders that 403 body inside a 200 page in some paths — verify the *effect* didn't happen, not
just the status code, when testing.)

## Rule 3 — restrict PII

Endpoints/pages that expose member **emails** (the member directory, a survey roster) are
admin- or survey-manager-only. Many members are minors; treat their contact info and activity as
sensitive.

## Rule 4 — respect the owner hierarchy

A survey **owner** outranks its managers. A `manage`-authorized manager can promote/demote
members — but must not be able to demote or remove the **owner**. Guard owner-targeting actions:
allow only the owner acting on themselves, or an admin (compare the target against
`Surveys::owner($survey_id)`).

## The public exceptions — by design

Two things are deliberately open and must stay that way:

- the **plot-by-id / plot-data API** (`api/plots`) — unauthenticated so external notebooks can
  fetch candidate data (candidate science only, no PII);
- the **JupyterHub session cookies** minted at login — a cross-domain SSO bridge, not a hole.

Document any new deliberate exception the same way; don't leave it looking like an oversight.

## When in doubt

Copy the closest existing enforced example rather than inventing a new check. The site's
`activity.php` (cross-member read), `admin.php` (impersonate + destructive delete), and
`surveys.php` (manage, reload, cancel/leave) are the canonical patterns; the API's
`datatablev1_0.php` and `viewedplotsv1_0.php` are the canonical filter-authorization patterns.
