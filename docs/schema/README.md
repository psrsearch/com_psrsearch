# Database schema

This is a table-by-table reference to the **`psrsearch`** MariaDB — the dedicated database that
holds all of the component's science and membership data, separate from the HubZero CMS's
`jos_*` database (see [Design → Architecture](../design/01-architecture.md#two-databases)).
Every table uses the `psrsearch_` prefix; it is dropped in the headings below.

The columns, types, and keys here were taken from the live schema. Where a column's meaning is
non-obvious, the note explains it; where a table's role is covered narratively, it links to the
[design](../design/README.md) manual.

## The tables at a glance

| Group | Tables | Chapter |
|-------|--------|---------|
| Identity & membership | `members`, `members_roles`, `usermap`, `schools`, `teams`, `teams_members`, `surveys`, `surveys_members`, `surveys_teams` | [1](01-identity-and-membership.md) |
| Plots & grading | `plots`, `viewed_plots`, `finished_plots`, `unfinished_plots`, `plots_tranche` | [2](02-plots-and-grading.md) |
| Workflow & caches | `requests`, `event_log`, the `*_rollup` caches, the certification tables, `search_cache` | [3](03-workflow-and-caches.md) |

## How the tables relate

```
   HubZero jos_users
        │  (user_id)
        ▼
     usermap ──────────► members ──< members_roles          schools
                            │  (member_id)                      │
             ┌──────────────┼───────────────┐                   ▼
             ▼              ▼               ▼                  teams ──< teams_members
     surveys_members   viewed_plots    event_log                │  (team_id)
             │              │                              surveys_teams
             ▼              ▼                                    │
         surveys ◄──── plots ──────► finished_plots         surveys
             │  (survey_id)  │
             │              └──────► unfinished_plots (work queue)
             ▼
     surveys_total_rollup   teams_*_rollup   (denormalized caches)
```

Read the arrows as "references": a `viewed_plots` row references a `plot_id`, a `member_id`, a
`survey_id`, and a `team_id`; a `surveys_members` row references a `survey_id` and a `member_id`;
and so on. These are logical relationships — the schema is lightly constrained (few enforced
foreign keys), so referential integrity is maintained in the application layer and reconciled by
the [cron](../design/05-rollups-and-cron.md).

## Conventions

- **Two id spaces.** A person is a HubZero `user_id` **and** a psrsearch `member_id`; the
  `usermap` table bridges them. Application code must translate, never conflate, the two — see
  [Design → Identity](../design/02-identity-and-auth.md#the-usermap-bridge).
- **Boolean-ish flags** are stored as small integers (`tinyint`/`int`) where `1` means set. Role
  and ACL flags (`owner`, `manager`, `leader`, `noise`, `rfi`, …) follow this pattern.
- **Timestamps.** Most workflow tables carry `created` / `modified` `datetime` columns and
  `created_by` / `modified_by` member ids.
- **Caches are derivable.** The `*_rollup` tables, `finished_plots`, and `unfinished_plots` are
  all derived from `viewed_plots` + `plots`; they exist for speed and the cron can rebuild them.
