# Teams & schools

Teams are where grading actually happens; a team belongs to a school (its parent organization).
This chapter is for **team leaders** and admins.

## Creating a team

A **Team Leader** creates a team during registration or from the teams area. Creating a team
means:

1. choosing (or creating) the **school** it belongs to — the university, high school, or
   institution;
2. naming the team (a display name and a url-safe alias);
3. setting its **join policy** (whether members may self-join or must be approved) and
   **discoverability** (whether the team is listed for others to find).

The creator becomes the team **owner/leader**.

## Team roles

Within a team each member carries flags (`psrsearch_teams_members`):

- **leader** — runs the team: manages membership, approves join requests, promotes members, and
  can view members' grading activity to mentor them;
- **mentor** — helps members: can view their activity, but doesn't run the team;
- **member** — grades.

A team leader manages these from the team's management page. Promoting a member to mentor or
leader, or removing a member, is a token-protected action.

## Managing membership

From the team page a leader sees the roster and the **pending join requests** for the team.
Accepting a request adds the member (with the `member` flag); the member can then grade any
survey the team has joined. See [requests & approvals](03-requests.md) for the queue mechanics.

To grade, a team needs to be **in a survey**. A team joins a survey (subject to the survey's
join policy); once joined, the team's members gain `team_member` standing in that survey and can
grade its candidates. Managing which surveys a team is in is done in coordination with the
survey's owner/manager.

## Schools

A **school** is minimal — a name and address — and exists to group teams under their
institution. Any team must belong to a school; if yours isn't listed when you create a team, you
add it (name + address).

Schools also matter for **discoverability**: when a prospective member registers and picks their
school, they see that school's teams to join. Keep school names clean and unambiguous so members
find the right team.

### Managing schools from the console

An admin manages schools from `/psrsearch/admin/schools` (see the
[console](01-console.md#schools-panel)). The list shows each school's member and team counts;
opening a school gives a detail page to:

- **edit** its name and address, with an audit trail of who created and last edited it;
- **manage its members** — add or remove members through a search-to-add picker;
- **manage its teams** — move a team into the school, or remove one;
- **delete** the school — refused while any member or team still depends on it, so deleting a
  school never orphans a team.

Teams are managed the same way from `/psrsearch/admin/teams`: a filterable, sortable list, and a
per-team page to edit the team and add/remove its members.

## Deleting teams

A team can be deleted (by an admin, from the [console](01-console.md#teams-panel)) only when it
is effectively empty — no graded activity and no real membership — so that deleting a team never
orphans grading work. If you're winding down a class, the members' *grades* persist in the
science tables regardless of the team's fate; the team record is just the working-group grouping.
