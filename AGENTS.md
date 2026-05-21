# Repository Guidelines

## Project Structure & Module Organization

This is a Laravel single-vendor ecommerce application. Treat `planning/Implementation-Plan.md` and `planning/master-plan (1).html` as the source of truth for scope and phase order.

Backend code lives in `app/`, with controllers split under `app/Http/Controllers/Admin`, `Auth`, and `User`. Models are in `app/Models`.

Routes are in `routes/web.php` and `routes/console.php`. Blade templates are under `resources/views/admin`, `resources/views/user`, and `resources/views/auth`. Frontend entry points are `resources/css/app.css` and `resources/js/app.js`. Migrations, factories, and seeders are in `database/`; tests are in `tests/Feature` and `tests/Unit`.

## Implementation Order

Follow the planned order: database setup, auth and `isAdmin`, admin category/product/order management, user product/cart/checkout flow, then QA cleanup. Do not wire checkout before product browsing and session cart behavior are usable.

## Build, Test, and Development Commands

- `composer install`: install PHP dependencies.
- `npm install --ignore-scripts`: install frontend dependencies.
- `composer run setup`: install dependencies, create `.env`, generate key, migrate, and build assets.
- `composer run dev`: start Laravel, the queue listener, log tailing, and Vite concurrently.
- `npm run build`: compile production frontend assets.
- `composer run test` or `php artisan test`: clear config and run the PHPUnit test suite.
- `vendor/bin/pint`: format PHP code using Laravel Pint.

## Coding Style & Naming Conventions

Follow Laravel conventions and PSR-4 autoloading. Use 4 spaces for PHP, JavaScript, Blade, and CSS; YAML uses 2 spaces. Keep LF line endings and final newlines as defined in `.editorconfig`.

Use PascalCase for classes such as `ProductController`, camelCase for methods and variables, and snake_case for database columns. Name Blade files by action, for example `resources/views/admin/products/create.blade.php`.

## Testing Guidelines

PHPUnit is configured through `phpunit.xml`. Feature tests belong in `tests/Feature` for HTTP flows, auth, carts, checkout, and admin behavior. Unit tests belong in `tests/Unit`.

Name test files with the `*Test.php` suffix. The test environment uses in-memory SQLite, array cache/session drivers, and sync queues, so tests should not depend on local `.env` state.

## Commit & Pull Request Guidelines

This checkout has no Git history. Use short, imperative commit subjects such as `Add cart checkout validation` or `Fix admin product update`.

Pull requests should include a summary, test results, linked issues, and screenshots for visible Blade or CSS changes.

## Security & Configuration Tips

Do not commit secrets from `.env`, logs from `storage/logs`, or generated cache files. Use `.env.example` for documented configuration defaults. Validate request data in controllers before writing to models, especially admin product/category inputs and checkout flows.
