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

- Two versions. `2.0` (stable): the text of `master`. `/` and `/latest/` lead to `/2.0/introduction`. `1.0`: the text of 1.0.x (the tag `v1.0.5`). It is not stable and not deprecated, so each of its pages has a banner that links to 2.0. The local port is `4325`.
- The changelog page comes from `CHANGELOG.md` at the root of the repository: `[Unreleased]` and 2.0.0 are on the page of 2.0, and 0.1.0 to 1.0.5 are on the page of 1.0.
- At a release, the entries of `## [Unreleased]` in `CHANGELOG.md` move under
  the heading of the release; the pages change in the same pull request as the
  code that they describe.
- A new major version (for example 3.0): from the root of the repository, copy the pages and the sidebar of the newest version, and put the new version first in `STABLE_VERSIONS` of `src/lib/site.mjs`. Then put the pages of the older version back to the text of its last release, and give the new version its upgrade page:

  ```bash
  docker run --rm -v "$PWD":/repo -w /repo/docs -e TMPDIR=/repo/docs/.tmp phalcon-docs pnpm exec docs-kit new-version 2.0 3.0
  ```

- The folder is not in the Composer package (`/docs export-ignore` in
  `.gitattributes`).
