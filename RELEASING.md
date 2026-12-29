# Releasing Eventful For Elementor

Pushing a version tag deploys the plugin to WordPress.org.

## Every release

1. Bump the version to `X.Y.Z` in all four places, and add the changelog and upgrade notice to `readme.txt`:
   - `eventful-for-elementor.php`: the `Version:` header
   - `eventful-for-elementor.php`: `EVENTFUL_ELEMENTOR_VERSION`
   - `readme.txt`: `Stable tag`
   - `package.json`: `version` (gulp names the zip from it)
2. Build with `yarn install && yarn build`. Commit on a release branch and push it. `main` only takes pull requests, and only when `php74` is green. Open a pull request into `main` titled `Release X.Y.Z`, and merge it with a commit message that starts with `Release `:

   ```bash
   gh pr merge <number> --merge --subject "Release X.Y.Z"
   ```

   Wait until `php74` is green on `main` too, then tag that commit (no `v` prefix). Only the repository owner can push tags. Pushing the tag starts the release:

   ```bash
   git switch main && git pull
   git tag X.Y.Z && git push origin X.Y.Z
   ```

3. Watch the Actions tab. The deploy stops if the tag, header, constant and `Stable tag` don't all match.
4. Publish the draft release on GitHub.

Rules:

- The commit message must start with `Release `, otherwise the readme and assets workflow also runs on the release commit.
- Tags have no `v` prefix: `2.5.0`, not `v2.5.0`.
- Change `Stable tag` only in release commits.

## Readme and asset changes between releases

Pushing a change to `readme.txt` or `.wordpress-org/` on `main` updates WordPress.org without a release. That workflow refuses to run while any other shipped file differs from trunk, for example unreleased code. The red "Other files have been modified" run is harmless, and the change goes out with the next release.

## This repository is public

Never commit customer details, passwords, server names, internal plans or private email addresses. Commit with GitHub's hidden `@users.noreply.github.com` address.
