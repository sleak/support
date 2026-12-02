# Changelog

## Unreleased

## 1.1.1 - 2026-12-02

- The release skill lives in `.agents/skills`. Claude Code reads it through `.claude/skills`.

## 1.1.0 - 2026-12-02

- PHP 8.4 and Laravel 13 are the only supported versions.
- Tests run on Pest 5.3.

## 1.0.1 - 2026-11-30

- Shared bug and feature-request templates.
- Dependabot checks Composer and GitHub Actions weekly.
- A release skill for Cursor and Claude.

## 1.0.0 - 2026-11-30

- `AttributeFactory`, `ClassFactory`, `InlineStyleFactory`, `Color`, `Slug`, and `General`.
- `Color` converts hex, RGB, HSL, and OKLCH, and covers mixing, contrast, and CSS color strings.
- `AttributeFactory::get()` escapes attribute names and values. `toArray()` stays raw, for Blade's attribute bag. Array values are stored as JSON and escaped only in `get()`.
- `ClassFactory::get()` returns the class list unescaped, so Blade or `AttributeFactory` can escape it once.
