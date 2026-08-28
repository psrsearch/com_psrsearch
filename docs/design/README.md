# Design

`com_psrsearch` is a HubZero CMS component that runs a **distributed pulsar-candidate grading**
workflow. Pulsar-search pipelines produce millions of candidate diagnostic plots; the component
puts those candidates in front of many human graders — students, educators, researchers,
organized into teams — and combines their independent judgments into a per-candidate
**consensus verdict**: a new pulsar, a known source, radio-frequency interference (RFI), or noise.

This manual is the architecture — the ideas and the pieces, and how a request flows through
them. For the tables themselves see the [database schema](../schema/README.md); for the code
layout see the [developer guide](../developer/README.md).

## The shape of the system

```
  pulsar-search pipelines
          │  load candidate diagnostic plots
          ▼
  ┌───────────────────┐     the autoselector      ┌────────────────────┐
  │  psrsearch_plots   │ ───── stages a queue ────▶ │ unfinished_plots   │  per-member work queue
  │  (11.6M candidates)│                           │ (proportioned)     │
  └───────────────────┘                            └─────────┬──────────┘
                                                              │  a member grades the next plot
                                                              ▼
                                                    ┌────────────────────┐
                                                    │   viewed_plots     │  one weighted vote per
                                                    │  (5M votes)        │  (plot, member)
                                                    └─────────┬──────────┘
                                        weighted votes ≥ threshold │
                                                              ▼
                                                    ┌────────────────────┐
                                                    │  finished_plots    │  consensus verdict
                                                    │  + survey/team     │  + rollup caches for
                                                    │    rollups         │  dashboards
                                                    └────────────────────┘
```

## The core concepts

- **Member** — a person who grades, identified by an internal `member_id`. A member is
  *bridged* to a HubZero user account (their ORCID login) through the `usermap` table; the two
  id spaces are deliberately separate. A member has one or more **roles** (`member`, `admin`,
  `psc-certified`, …).
- **Team** — a group of members (a classroom, a club, a research group), belonging to a
  **school** (its parent organization). Team membership carries per-member flags: plain
  `member`, `mentor`, or `leader`.
- **Survey** — a named corpus of candidate plots to be graded (e.g. `AO327`, `gbt350`). Teams
  join surveys; a member's ability to *read*, *grade*, or *manage* a survey is an ACL derived
  from their survey and team roles (`owner`, `manager`, `member`, `team_member`).
- **Plot** — one candidate: a diagnostic image plus its measured parameters (period, DM, S/N,
  sky position, …) and a `plot_type` (prepfold folded-profile candidate, or single-pulse).
- **Grade / vote** — a member's judgment of a plot, recorded in `viewed_plots` with a
  **weight** (higher for more experienced graders). One row per `(plot, member)`.
- **Consensus** — once a plot's summed vote weight crosses the survey's `grade_nmembers`
  threshold it is *finished*: a row in `finished_plots` holds the agreed verdict and the vote
  tallies, and the plot leaves the work queue.

## The chapters

- **[Architecture](01-architecture.md)** — the HubZero component, the two databases and why
  they're separate, and the per-request lifecycle (`base.php`: who you are, what you may do).
- **[Identity & authorization](02-identity-and-auth.md)** — ORCID as the authoritative login,
  the `usermap` bridge, the roles table, and how the survey/team ACL is resolved on every
  request. Impersonation.
- **[The domain model](03-domain-model.md)** — surveys, teams, schools, members, and the
  request/approval flow that ties them together (joining, promotions, role grants).
- **[The grading pipeline](04-grading-pipeline.md)** — the life of a candidate: loading, the
  autoselector work queue and its plot-type proportioning, weighted voting, and the
  consensus finalization.
- **[Rollups & cron](05-rollups-and-cron.md)** — the denormalized total/rollup caches that
  power dashboards, why they can drift, and the nightly cron that re-stages queues and
  reconciles totals from ground truth.
- **[API & integrations](06-api-and-integrations.md)** — the DataTables-backed JSON API, the
  intentionally-public plot endpoints for notebooks, the JupyterHub session bridge, and
  certification.
