# API & integrations

Beyond the server-rendered site, the component exposes a JSON **API** and bridges to two
external systems — public notebook access and JupyterHub. Certification is the fourth piece
that ties grading privilege to a demonstrated skill check.

## The DataTables-backed API

Most API endpoints exist to feed [DataTables](https://datatables.net/) grids in the UI — the
survey/team member rosters, the survey/team plot lists, the activity views. They speak the
DataTables **server-side** protocol: the client sends `draw`, `start`, `length`, `columns[]`,
`order[]`, and `search[value]`, and the endpoint returns that page of rows plus the total
counts, doing the sorting, filtering, and pagination in SQL. (The **admin** console's member,
team, and school lists are the exception — they are server-rendered rather than DataTables
grids; see [Admin → console](../admin/01-console.md#the-cadmin-design-system).)

Two rules make this safe (they were hardened deliberately; see the
[developer guide](../developer/04-authorization.md)):

- **The `ORDER BY` is whitelisted.** The client names a column and direction to sort by; the
  server maps those to a known-safe column and normalizes the direction to `ASC`/`DESC` rather
  than interpolating client text into SQL. The `search` term is bound and its LIKE wildcards
  escaped.
- **Filters are authorized.** `datatable/plots` accepts `survey_id`, `team_id`, and `member_id`
  filters — each is gated by the same relational rule the site uses (survey read permission,
  team membership, or a `canViewMember` relationship), so the API cannot be used to enumerate
  another survey/team/member's data.

## Intentionally public plot endpoints

A deliberate exception to "everything is authorized": the plot-by-id and plot-data endpoints
(`api/plots`) are **public by design**. They return a plot's ids and diagnostic data without a
login, because a Jupyter notebook app running on a *different* host needs to fetch candidate
plot data by id to render and analyze it. This is not an oversight — it is a documented
integration point, and the endpoints expose only candidate data (not member PII). Contributors
should not "fix" this by re-adding an auth check.

## The JupyterHub bridge

The site issues signed cookies so that a member logged into the HubZero site is recognized by
the collaboration's JupyterHub (`hub.pulsars.nanograv.org`) and a companion certification app
without a second login. On login (in the PSC user plugin, `plugins/user/psc`), the component
mints two HMAC-signed, base64url-encoded session cookies — one for the certification service and
one for JupyterLab — scoped to the `.pulsars.nanograv.org` domain, and clears them on logout.
The plot viewer's "open in notebook" links carry the plot id into an nbtemplate URL on that hub,
so a grader can jump from a candidate straight into a notebook that loads it (via the public
plot API above).

## Certification

Grading some surveys requires the grader to be **certified** — to have demonstrated they can
tell a plausible candidate from RFI and noise. Certification is its own small subsystem:

| Table | Holds |
|-------|-------|
| `psrsearch_certifications` | the certification definitions (type, name, title, description) |
| `psrsearch_certification_sets` / `_current_certification_set` | the set of plots that make up a certification test |
| `psrsearch_certification_plot` | the plots in a set, with their known answers |
| `psrsearch_completed_certifications` | who has completed which certification |

A survey with `cert_required = 1` is closed to graders who do not hold the `psc-certified`
role; passing certification adds that role (reconciled in the [base controller](01-architecture.md#the-request-lifecycle)),
opening the cert-required surveys. The certification test itself is administered through the
companion app reached via the JupyterHub bridge above; `com_psrsearch` holds the definitions and
the completion records and enforces the `cert_required` gate.
