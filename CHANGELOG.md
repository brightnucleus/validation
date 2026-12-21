# Change Log
All notable changes to this project will be documented in this file.
This project adheres to [Semantic Versioning](http://semver.org/).

## Unreleased
### Changed
- The proposed 0.2.0 release requires PHP 8.0 or later. Keep 0.1.x on PHP 7.4.
- Require PHPUnit `^9.6.33` for development to exclude versions affected by [CVE-2026-24765](https://github.com/sebastianbergmann/phpunit/security/advisories/GHSA-vvj3-c3rp-c85p).
- Test that failures from a concrete `Validatable` can be caught through both exception interfaces. Clarify the thrown type in PHPDoc without changing either interface.

## [0.1.0] - 2017-06-29
### Added
- Initial release to GitHub.

[0.1.0]: https://github.com/brightnucleus/validation/compare/v0.0.0...v0.1.0
