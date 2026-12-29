# Releasing Eventful For Elementor

Pushing a version tag deploys the plugin to WordPress.org. Delete the "First release only" section after the first live release.

## First release only

`deploy.yml` starts with `dry-run: true`, so the first tag commits nothing to WordPress.org.

1. Follow "Every release" below with a version above 2.4.0.
2. Check the log: Actions → the run → Deploy → expand "Deploy to WordPress.org" → nested `deploy.sh`.
   - No `E170001`.
   - `Using .distignore` appears.
   - No `D` lines. The long `A tags/...` list is just the checkout.
   - `M` only on expected files. `A vendor/composer/LICENSE` is expected on this first release.
   - It ends with `Dry run: Files not committed.`
3. Go live, replacing `X.Y.Z` with the version:

   ```bash
   sed -i '' '/dry-run: true/d' .github/workflows/deploy.yml
   git add .github/workflows/deploy.yml
   git commit -m "Turn off deploy dry run"
   git push origin main
   ```

4. Delete the draft GitHub release from the dry run, then move the tag so the deploy runs again:

   ```bash
   git tag -d X.Y.Z && git push origin :refs/tags/X.Y.Z && git tag X.Y.Z && git push origin X.Y.Z
   ```

5. The log should end with `Committed revision`. Check the plugin page on wordpress.org, then publish the draft release.
6. Delete this section.

## Every release

1. Bump the version to `X.Y.Z` in all four places, and add the changelog and upgrade notice to `readme.txt`:
   - `eventful-for-elementor.php`: the `Version:` header
   - `eventful-for-elementor.php`: `EVENTFUL_ELEMENTOR_VERSION`
   - `readme.txt`: `Stable tag`
   - `package.json`: `version` (gulp names the zip from it)
2. Build and release:

   ```bash
   yarn install && yarn build
   git add -A
   git commit -m "Release X.Y.Z"
   git tag X.Y.Z
   git push origin main --tags
   ```

3. Watch the Actions tab. The deploy stops if the tag, header, constant and `Stable tag` don't all match.
4. Publish the draft release on GitHub.

Rules:

- The commit message must start with `Release `, otherwise the readme and assets workflow also runs on the release commit.
- Tags have no `v` prefix: `2.5.0`, not `v2.5.0`.
- Change `Stable tag` only in release commits.

## Readme and asset changes between releases

Pushing a change to `readme.txt` or `.wordpress-org/` on `main` updates WordPress.org without a release. That workflow refuses to run while any other shipped file differs from trunk, for example unreleased code. The red "Other files have been modified" run is harmless, and the change goes out with the next release.
