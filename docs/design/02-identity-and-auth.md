# Identity & authorization

Two questions are answered on every request: **who is this** (identity) and **what may they
do** (authorization). Identity is bridged from HubZero; authorization is a per-survey,
per-team ACL derived from role flags.

## ORCID is the authoritative login

Members sign in with [ORCID](https://orcid.org/) — the researcher-identity provider — through
HubZero's ORCID authentication plugin. There is no local password for grading accounts; the
ORCID iD *is* the identity. The HubZero username for a psrsearch member is derived from their
ORCID iD (`u` followed by the iD with dashes turned to underscores, e.g.
`u0000_0001_7697_7422`), and their name comes from ORCID.

This has one wrinkle worth knowing: ORCID's public API only returns an email address if the
member marked it public, so the login flow tolerates a missing email — a first-time login with
no ORCID email is carried through a registration-completion step rather than being rejected.
The username hint offered on that form is always derived from the ORCID iD (never from the
email local-part, which may contain characters that are not valid in a login name).

## The usermap bridge

The grading system and the CMS keep **separate identifiers**:

- HubZero identifies a person by `jos_users.id` (a `user_id`).
- psrsearch identifies a grader by `psrsearch_members.member_id`.

The `psrsearch_usermap` table is the one-to-one bridge between them:

```
usermap:  user_id  ─────────►  member_id
          (HubZero)            (psrsearch)
```

`Usermap::member_id($user_id)` and `Usermap::user_id($member_id)` translate in each direction.
A logged-in HubZero user with **no** usermap row is not yet a member — the base controller
sends them into registration, where completing the form creates the `members` row and the
`usermap` link. This indirection is why a member record can exist and be graded against even
if the HubZero account is later changed, and why the two id spaces must never be conflated in
code.

## Roles

A member's coarse capabilities are **roles**, stored one-row-per-role in
`psrsearch_members_roles`:

| Role | Meaning |
|------|---------|
| `member` | an ordinary grader |
| `admin` | full psrsearch administration (the console, survey/team/school management, impersonation) |
| `psc-certified` | has passed certification; may grade cert-required surveys |
| `student`, `educator`, … | descriptive member-type roles |

`Roles::in_role($member_id, 'admin')` is the test. Note that a psrsearch `admin` is distinct
from a HubZero super-user — the two are checked independently, and most psrsearch admins are
**not** HubZero super-users. Both the site base controller and the API base controller treat
either as admin.

## The survey / team ACL

Fine-grained authority is **relational**, not a global role: it depends on the member's
standing *in a particular survey or team*. Two tables carry the flags:

- `psrsearch_surveys_members` — per `(survey, member)`: `owner`, `manager`, `member`,
  `team_member`.
- `psrsearch_teams_members` — per `(team, member)`: `leader`, `mentor`, `member`.

The central predicate is:

```php
Surveys::isAllowed($member_id, $survey_id, $action)   // $action: read | grade | manage | ...
```

Its rules, in short:

- an **owner** of the survey may do anything;
- a **member**, **team_member**, **manager**, or **owner** may `read`/`grade`/`search`;
- only a **manager** or **owner** may `create`/`update`/`delete`/`manage`.

Reading another member's data (their grade history, their monthly activity) is governed by a
separate relationship test rather than a survey action:

```php
Teams::canViewMember($viewer, $target)     // $viewer is a mentor/leader of a team the target is in
Surveys::canViewMember($viewer, $target)   // $viewer is an owner/manager of a survey the target is in
```

A member may always view themselves; an admin may view anyone; otherwise one of the two
`canViewMember` relationships must hold. The site pages (activity, per-survey member plots) and
the API endpoints (`datatable/plots`, `viewedplots/totalsByMonth`) all gate a client-supplied
`member_id` through exactly this rule, so a grader cannot enumerate another student's history by
editing an id in a URL.

## Impersonation

An admin can **impersonate** another member — act with that member's `member_id` for the rest
of the session — to reproduce a problem or check what a student sees. The impersonation target
is held in the session (`Session::set('impersonate', $member_id)`), read at the top of
`Usermap::member_id()` so the whole request behaves as the impersonated member. Because it is a
state change that alters authority, impersonation is a token-protected POST, with an explicit
"stop impersonating" control; it is never a bare GET link (which a cross-site `<img>` could
otherwise trigger).
