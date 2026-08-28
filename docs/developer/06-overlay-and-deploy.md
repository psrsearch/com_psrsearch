# The app overlay & deploy

## Two trees, layered

The live site is a HubZero CMS install with a **site overlay**:

- **The CMS core** — upstream `hubzero-cms`, a large tracked tree, updated from upstream. This
  is where the ORCID auth plugin, the members component, the framework (`Hubzero\Database\Driver`,
  the router, sessions) live.
- **The app overlay** — the site's own code under `app/`, layered on top of core. It is
  git-ignored by the core repo, and its subtrees are their own repositories. `com_psrsearch`
  lives at `app/components/com_psrsearch/` as one such repo.

So a change to the grading component is a commit in the **com_psrsearch** repo; a change to, say,
the ORCID login flow is a commit in the **core** repo. They ship independently.

## Remotes

`com_psrsearch` has two remotes and is pushed to both:

- `github` — `git@github.com:psrsearch/com_psrsearch.git`
- `origin` — the GitLab mirror (`git@gitlab.hubzero.org:psc/com_psrsearch.git`)

The working branch is `master`. Push a merged change to **both** remotes.

The CMS core is the `hubzero-cms` repository on its own remote/branch (the site tracks a
`2.x-main` line); core changes are pushed there.

## How a change reaches the live site

1. Make the change in the component repo on a branch off `master`.
2. Add/adjust its **test** (chapter 5); run the suite green.
3. For anything user-facing that PHPUnit can't cover (the plot viewer, an auth/CSRF flow),
   verify against the live site with the headless-browser harness.
4. Commit (small, focused, with a message that states the behavior and why), merge to `master`,
   and push to both remotes.
5. The site's deploy brings the new component code into `app/components/com_psrsearch/`.

## Gotchas specific to this overlay

- **Config lives in the site config, not stray files.** HubZero merges every file in the app's
  `config/` directory into the live application config. Never put per-purpose config (test DB
  creds especially) in `app/config/` — it will override the real settings for every request.
  (See [testing](05-testing.md) and [Design → Architecture](../design/01-architecture.md).)
- **The second database is not in the CMS.** Don't reach for `App::get('db')` for grading data;
  use `Models\Database::getPsrsearchDBO()` (chapter 2).
- **Match the file you're editing.** Parts of this component predate current PHP conventions;
  keep diffs minimal and idiomatic to the surrounding code rather than reformatting.
- **Two id spaces.** HubZero `user_id` vs. psrsearch `member_id`, bridged only by `Usermap`.

## This documentation

The docs you're reading live in the component repo under `docs/` (Markdown) and are published as
a static site via GitHub Pages from `gh-pages/`:

- `gh-pages/build_site.py` — a small `markdown-it-py` static-site generator;
- `gh-pages/site.json` — the site config (which docs, in what order);
- `gh-pages/templates/`, `gh-pages/assets/` — the HTML templates and CSS;
- `gh-pages/public/` — the built site, committed and re-deployed by
  `.github/workflows/pages.yml` on push.

To build locally: `pip install markdown-it-py && python3 gh-pages/build_site.py`, then open
`gh-pages/public/index.html`. A `.githooks/pre-commit` (enable with
`git config core.hooksPath .githooks`) rebuilds and re-stages `gh-pages/public/` whenever you
change a doc or the site machinery, so the committed site never drifts from its source.
