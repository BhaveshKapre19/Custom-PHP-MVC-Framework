# Changelog

All notable changes to this project will be documented in this file.

## [1.0.1] - 2026-12-14

### Fixed
- Added `"license": "MIT"` to `composer.json` so Packagist detects the package license metadata.

## [1.0.0] - 2026-12-14

### Added
- Composer PSR-4 autoloading (`App\` -> `app/`, `Tests\` -> `tests/`) and `.env` configuration support via `.env.example`.
- `App\Core\Router`, `App\Core\Controller`, and `App\Core\Database` with strict PHP 8.3 types.
- `App\Helpers\Csrf` token generation/verification and `POST`-only enforcement for state-changing admin actions.
- `App\Helpers\FileUploader` with `finfo` MIME validation (`jpg`, `png`, `webp`), 2 MB size cap, and randomized filenames.
- PHPUnit 11 test suite (`tests/RouterTest.php`, `tests/SecurityHelpersTest.php`, `tests/FileUploaderTest.php`, `tests/ModelsIntegrationTest.php`).
- Redesigned Bootstrap 5.3 UI/UX across public and admin views with shared `post_card.php` and `errors/error.php`.

### Fixed
- Eliminated Admin authentication redirect loop and missing `exit` in `redirect()`.
- Enforced `admin`/`author` roles and post ownership checks in `Admin` controller.
- Fixed SQL injection in `Post::searchPost()` using prepared statement bindings.
- Removed deprecated `FILTER_SANITIZE_STRING` usage and dynamic controller properties for PHP 8.3 compatibility.
- Fixed `User::DelUser()`, `User::login()` missing-user handling, `Category::updateCategorie()`, and case-sensitive view paths.
