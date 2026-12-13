# Contributing to Custom-PHP-MVC-Framework

Thank you for considering contributing!

## Development Setup

1. Fork and clone the repository:
   ```bash
   git clone https://github.com/BhaveshKapre19/Custom-PHP-MVC-Framework.git
   cd Custom-PHP-MVC-Framework
   ```
2. Install dependencies (PHP 8.3+ and Composer required):
   ```bash
   composer install
   ```
3. Copy `.env.example` to `.env` and configure your local database if testing with MySQL.

## Running Checks

Before opening a pull request, ensure syntax lint and tests pass with zero warnings:

```bash
php vendor/bin/phpunit
```

## Pull Request Guidelines

- Keep changes focused and minimal (one feature or fix per PR).
- Use `declare(strict_types=1);` and explicit PHP 8.3+ type hints on new or modified code.
- Escape all view output with `e()` and protect state-changing forms/routes with `Csrf::field()` + `requirePostWithCsrf()`.
- Add or update PHPUnit tests in `tests/` for non-trivial logic or bug fixes.
