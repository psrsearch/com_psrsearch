# com_psrsearch documentation

`com_psrsearch` is a HubZero CMS component that runs the Pulsar Science Collaboratory's
**pulsar-candidate grading** workflow: pulsar-search pipelines load millions of candidate
plots, members organized into teams grade them through a plot viewer, and a weighted-consensus
scheme decides whether each candidate is a new pulsar, a known source, RFI, or noise.

These five manuals cover the system from different angles:

- **[Design](design/README.md)** — the architecture. The two-database model, ORCID identity,
  the survey/team/member domain and its ACL, the autoselector work queue, weighted-consensus
  grading, the rollup and cron machinery, and the public API and JupyterHub bridge. Start here
  for the mental model.
- **[Database schema](schema/README.md)** — a table-by-table reference to the `psrsearch`
  MariaDB: identity and membership, candidate plots, the three grading tables, requests,
  certifications, the event log, and the rollup caches — columns, keys, and relationships.
- **[User guide](user/README.md)** — for members: ORCID sign-in, joining a team and a survey,
  reading and grading a candidate (prepfold and single-pulse), keyboard grading, certification,
  and following your own activity.
- **[Administration](admin/README.md)** — for survey owners, team leaders and site admins:
  managing surveys, teams and schools; approving join and role requests; roles and the ACL;
  certification sets; staging and reloading work queues; and the cron jobs.
- **[Developer guide](developer/README.md)** — for contributors: the component layout, the
  models/controllers/API structure, the separate DB connection, the DataTables server-side
  protocol, the authorization primitives, the PHPUnit test framework, and the app-overlay
  deploy model.

## The authoritative sources

The system these docs describe is a live deployment. Where a doc states a column name, a role
flag, or a threshold, it was taken from:

- the `psrsearch` MariaDB schema (the tables under the `psrsearch_` prefix), and
- the component source under `models/`, `site/controllers/`, and `api/controllers/`.

Runnable material — the SQL schema, the models, the tests — lives in the repository outside
`docs/`; these manuals are the narrative over it.

These docs are also published as a site via GitHub Pages. The build machinery lives in
`gh-pages/` — a small `markdown-it-py` static-site generator (`gh-pages/build_site.py`) driven
by `gh-pages/site.json`; the built site is committed at `gh-pages/public/` and re-deployed by
the `pages.yml` workflow.
