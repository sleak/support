---
name: release
description: >-
  Cuts a Support release: changelog, checks, an annotated v-tag, and the
  GitHub release workflow. Use when releasing, tagging, publishing, or
  bumping Support, or when the user mentions a version, changelog, or
  Packagist.
---

# Release Support

The package version is the git tag. `composer.json` has no version field. Do not add one.

Support does not require Acorn. Its PHP constraint stays `^8.2` and `illuminate/support` stays `^11.0|^12.0|^13.0` unless the code itself drops a line.

## Before the commit

1. Release from `main`. The tree is clean apart from the release edits.
2. In `CHANGELOG.md`, move `## Unreleased` into `## x.y.z - YYYY-MM-DD`. Leave an empty `## Unreleased` section. Keep the existing bullet style.
3. Run `composer test`, `vendor/bin/pint --test`, and `composer analyse`.
4. `composer.lock` is gitignored. Do not commit it.

Use the version the user named. Otherwise pick the next semantic version from the changelog: patch for fixes, minor for compatible additions, major for breaks.

## Tag

Annotated tag, `v` prefix, same number as the changelog heading.

```bash
git tag -a vX.Y.Z -m "Release Support X.Y.Z."
git push origin HEAD
git push origin vX.Y.Z
```

Push the commit, then the tag. Do not move, delete, or force-push a tag that is already on origin.

## After the tag

`.github/workflows/release.yml` runs on `v*`. It tests and opens the GitHub release with `support.zip`. Do not create that release with `gh release create`. Packagist reads the tag, not the zip.

Watch the Release workflow. Fix a failed run with a new commit and a new tag.
