# Changelog

All notable changes to this project will be documented in this file.

## [2.0.0](https://github.com/TimeZHero/laravel-enhanced-enums/compare/v1.0.0...v2.0.0) (2026-11-14)

### ⚠ BREAKING CHANGES

- Laravel 13 is required; Laravel 12 is no longer supported.
- `#[TranslationStrategy]` takes a `Translation` enum case (`Translation::Keys`, `Translation::Json`) instead of a string, and the `TranslationStrategy::KEYS` / `JSON` constants are gone.
- `toSelectList()` keeps declaration order instead of sorting by value, and always returns a base `Collection`.
- `getLabel()` returns the headlined case name, not the translation key, when a case has no translation.
- `wrap()` and `is()` match raw values by identical string form: `'1.0'`, `' 1'` and `'01'` no longer match an integer case `1`.

### Features

- support pure enums, with the case name standing in for the value ([f0f64e7](https://github.com/TimeZHero/laravel-enhanced-enums/commit/f0f64e71e80e2fdf39f18f39ed70d4285942caf3))
- fall back to the headlined case name when a translation is missing ([f0f64e7](https://github.com/TimeZHero/laravel-enhanced-enums/commit/f0f64e71e80e2fdf39f18f39ed70d4285942caf3))
- add the `Translation` enum for `#[TranslationStrategy]` ([f0f64e7](https://github.com/TimeZHero/laravel-enhanced-enums/commit/f0f64e71e80e2fdf39f18f39ed70d4285942caf3))

### Bug Fixes

- `wrap()` returns `null` instead of throwing a `TypeError` for a non-numeric string on an int-backed enum ([f0f64e7](https://github.com/TimeZHero/laravel-enhanced-enums/commit/f0f64e71e80e2fdf39f18f39ed70d4285942caf3))
- `is()` no longer treats numeric-looking strings such as `'1e1'` and `'10'` as equal ([f0f64e7](https://github.com/TimeZHero/laravel-enhanced-enums/commit/f0f64e71e80e2fdf39f18f39ed70d4285942caf3))

### Documentation

- document the 2.0 behaviour and add AGENTS.md ([a4ae6f8](https://github.com/TimeZHero/laravel-enhanced-enums/commit/a4ae6f85a5822d543f578174d7028b326c277878))

### Build System

- require Laravel 13 and bump dev dependencies to their latest majors ([ac31456](https://github.com/TimeZHero/laravel-enhanced-enums/commit/ac31456cded78db3b2a89bf7a9cc89fda071dca2))

### Continuous Integration

- remove the GitHub workflows ([f693bb7](https://github.com/TimeZHero/laravel-enhanced-enums/commit/f693bb7a2d8d0ade8bf833ace072a4bf9ccf6bce))

## [1.0.0](git@github.com-personal:TimeZHero/laravel-enhanced-enums/releases/tag/v1.0.0) (2025-12-27)

### Features

- add PHPUnit configuration and GitHub Actions workflow for testing ([1ccda74](git@github.com-personal:TimeZHero/laravel-enhanced-enums/commit/1ccda7433ee02ad3d215d56bb80a06f97183bd63))
- added the code for the exposed trait ([77a5242](git@github.com-personal:TimeZHero/laravel-enhanced-enums/commit/77a52420d62b439a3ed592e9775bdb72393c1d35))

### Documentation

- add README.md with installation, usage, and method details for Laravel Enhanced Enums ([f44bb89](git@github.com-personal:TimeZHero/laravel-enhanced-enums/commit/f44bb891a0781910c08fbfd5e1e4e3e6eae61c05))

### Tests

- implemented all the tests to run ([d6aca25](git@github.com-personal:TimeZHero/laravel-enhanced-enums/commit/d6aca25469ccb7f500699f576abb2fe6b236e43a))

### Chores

- **release:** 1.0.0 ([68af721](git@github.com-personal:TimeZHero/laravel-enhanced-enums/commit/68af72135365074f9794ec54927050a21dd7da54))
- add Pint configuration and GitHub Actions workflow for linting ([d2b6784](git@github.com-personal:TimeZHero/laravel-enhanced-enums/commit/d2b6784881526b485209e234d98b06aa186b99f7))
