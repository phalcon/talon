# The documentation site

The site of this package, built with the Phalcon docs kit
([`@phalcon/docs-kit`](https://github.com/phalcon/assets/tree/master/docs-kit)).
The kit has the components, the layouts, the styles and the scripts; this
folder has the values of the site (`src/lib/site.mjs`), the pages
(`src/content/docs-<version>/`) and the sidebars (`src/sidebar/<version>.mjs`).

- Serve it locally: `docs/serve` (then http://localhost:<port of package.json>).
- Build and check it: see the guide of the kit.

The guide of the kit lists the files of a site, the `docs-kit` commands, and
how to add a version.

## This site

- One version, `1.0` (stable): the text of `master`. `/` and `/latest/` lead to
  `/1.0/introduction`. The local port is `4325`.
- The changelog page comes from `CHANGELOG.md` at the root of the repository:
  every release, 0.1.0 to the newest, is on the page of 1.0.
- At a release, the entries of `## [Unreleased]` in `CHANGELOG.md` move under
  the heading of the release; the pages change in the same pull request as the
  code that they describe.
- A new major version (for example 2.0): from the root of the repository, copy
  the pages and the sidebar of 1.0, then add the version to `STABLE_VERSIONS`
  of `src/lib/site.mjs`:

  ```bash
  docker run --rm -v "$PWD":/repo -w /repo/docs -e TMPDIR=/repo/docs/.tmp phalcon-docs pnpm exec docs-kit new-version 1.0 2.0
  ```

- The folder is not in the Composer package (`/docs export-ignore` in
  `.gitattributes`).
