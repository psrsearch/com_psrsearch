# psrsearch-editor (CKEditor 5 build)

A component-local CKEditor 5 build for the certification **page editor**
(`site/views/admin/tmpl/cert_page.php`). It replaces the stock HubZero
`ckeditor5` plugin (a minimal 2021 build with no image/media support) so the
editor has **image upload**, **media embed** (YouTube/Vimeo), and **source
editing** — wired to the psrsearch upload endpoints.

## Why component-local

- The core `plugins/editors/ckeditor5` build has none of the image/media
  plugins compiled in, and lives in the tracked upstream (`core/`).
- CKEditor 4 (the site default) has them but is end-of-life and being removed.

So this build lives in the component (site code) and touches nothing in core.

## Build

```
cd editor-src
npm install            # ckeditor5 + esbuild (node_modules is gitignored)
npm run build          # -> ../site/assets/js/psrsearch-editor.js + ../site/assets/css/psrsearch-editor.css
```

The **built bundle is committed** (`site/assets/js|css/psrsearch-editor.*`) so
deploys don't need npm — rebuild and commit it when `src/editor.js` changes.

## What it exposes

`window.PsrsearchEditor.create(el, { imageUploadUrl, tokenField })` — a
`ClassicEditor` with a custom upload adapter that POSTs the file plus the CSRF
token (as a form field, which HubZero's `checkToken` reads from the body) to the
given endpoint and inserts the returned URL. `mediaEmbed.previewsInData` is on,
so pasted YouTube/Vimeo URLs are stored as embeddable HTML.

Endpoints it talks to (in `site/controllers/admin.php` / `thumb.php`):
- `POST /psrsearch/admin/certifications/upload-image`
- `POST /psrsearch/admin/certifications/upload-video`
- `GET  /psrsearch/certmedia/<name>` (served via `Hubzero\Content\Server`)
