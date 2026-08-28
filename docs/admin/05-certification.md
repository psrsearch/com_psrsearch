# Certification

Certification gates who may grade certain surveys: a survey with `cert_required = 1` is open
only to members who hold the **`psc-certified`** role. This chapter covers how certification is
structured and how the gate behaves.

## What certification is

A certification is a graded test built from candidates whose answers are already known. A member
works through the set; getting enough right demonstrates they can distinguish a plausible pulsar
from RFI and noise. Passing grants `psc-certified`, which opens cert-required surveys.

## How it's structured

Four tables (see [Schema → Workflow & caches](../schema/03-workflow-and-caches.md#certification)):

| Table | Holds |
|-------|-------|
| `certifications` | the certification **definitions** — type, name, title, description |
| `certification_sets` | the plots that make up a test, per certification (`cert_id` → `cert_plot_id`) |
| `current_certification_set` | the active set for a certification/member context |
| `certification_plot` | the plots in a set, with their known answers |
| `completed_certifications` | who has completed which certification |

Building a certification means defining it in `certifications` and assigning a set of
known-answer plots to it. In practice the certification **test itself** is administered through
the collaboration's companion app (reached via the [JupyterHub bridge](../design/06-api-and-integrations.md#the-jupyterhub-bridge)
— the member's sign-in carries over); `com_psrsearch` holds the definitions and the completion
records and enforces the gate.

## The gate

The enforcement is simple and lives in the request lifecycle:

1. A survey has `cert_required = 1`.
2. When a member enters/greades it, the code checks `Roles::in_role($member_id, 'psc-certified')`.
3. If they're not certified, they're stopped with a message and a link to get certified.

A member's certification status is **reconciled on each request** in the base controller: a
member whose record shows they've completed the required certification is added to the
`psc-certified` role, so the gate opens automatically the next time they visit — no manual role
grant needed.

## Operating notes

- **Opening a survey to only certified graders**: set its `cert_required` flag. Members without
  the role are then blocked (and pointed at certification) until they pass.
- **A member passed but still can't get in**: their `psc-certified` role is granted on the next
  request after completion is recorded — a fresh page load should clear it. If it doesn't, check
  that their `completed_certifications` row exists and that their member status reflects it.
- **Preparing a group to certify**: mentors and leaders can shepherd members through the
  certification; there's no per-member admin action needed beyond making sure they're members of
  a team and can reach the certification app.
