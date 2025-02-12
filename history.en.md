# Repository History

This document provides English translations of the README content for each commit in the `php` repository.

### 2025-02-12 | 11.2
- Message: PHP 8.4 adoption, Sanctum tokens, cross-channel reporting and CLI analytics
- Context (from README): Laravel 11 billing suite on PHP 8.4 with Sanctum-authenticated API, Vue desktop reports tab, Blade dashboard widgets, reporting CLI, and PHP 8.4 property hooks via a Money value object.
- Highlights:
  - Composer bumped to `php ^8.4`; Laravel Sanctum configured (`config/sanctum.php`, guard `auth:sanctum`, migration `personal_access_tokens`, `HasApiTokens` on User, middleware registered).
  - New `App\Services\Billing\BillingReportService` powering `/api/reports/summary`, the Vue desktop **Reports** tab, the `/home` dashboard and `php artisan billing:report`.
  - Desktop SPA gains a fourth tab with KPI cards, top clients/products tables and recent invoices list (period filters supported).
  - Fresh `billing:report` Artisan command (Laravel Prompts, `--from/--to/--json`) delivering analytics directly in the CLI.
  - PHP 8.4 property hooks showcased via `App\ValueObjects\Money`, ensuring consistent rounding across `FactureService` and the `Facture` model.
  - Test suite extended (`BillingApiTest` updated for Sanctum tokens, new `BillingReportTest` and `BillingReportCommandTest`) with README and portfolio documentation refreshed.

### 2024-04-24 | 11.0
- Message: Upgrade to Laravel 11 + PHP 8.3 (shared domain service, CRUD console command, health endpoint, extended tests)
- Context (from README): Laravel 11 billing suite (PHP 8.3, unified FactureService, Vite 5, interactive and scriptable console) covering web, API, desktop and console apps.
- Highlights:
  - Core bump to PHP ^8.3 and `laravel/framework ^11.0`, adoption of `Application::configure`, refreshed `public/index.php` / `artisan`, new `/health` route and enriched `.env.example` (locale, timezone, Vite, session/log).
  - Dependency refresh (Vite 5, `laravel-vite-plugin ^1.0`, Bootstrap 5.3, Sass 1.71, Guzzle 7.9, Collision 8, Ignition 3, PHPUnit 10.5) plus configurable `LOG_STACK` and `SESSION_ENCRYPT`.
  - Introduction of `App\Services\Billing\FactureService` to consolidate invoice create/update logic (transactions, line normalisation, total recalculation) across web, API, desktop and console layers.
  - New `php artisan billing:crud` command enabling full CRUD (clients, products, invoices, details) via JSON payloads alongside the interactive assistant.
  - Strengthened test coverage (`tests/Unit/FactureServiceTest`, `tests/Feature/BillingCrudCommandTest`), README/portfolio refresh (FR/EN/AR) and publication of a JSON health endpoint.

### 2023-04-18 | 10.0
- Message: Upgrade to Laravel 10 + PHP 8.2 (Vite, Bootstrap 5, richer console, API test suite)
- Context (from README): Laravel 10 billing suite (Vite + Bootstrap 5, PHP 8.2 enum, Vue desktop SPA, extended artisan command) covering web, API, desktop and console.
- Highlights:
  - Upgrade to PHP ^8.2 and `laravel/framework ^10.0` with refreshed dependencies (`laravel/ui ^4.2`, `guzzlehttp/guzzle ^7.7`, `spatie/laravel-ignition ^2.0`, PHPUnit 10).
  - Switched from Laravel Mix to Vite (`laravel-vite-plugin`), ESM assets (`resources/js/app.js`, `resources/js/desktop.js`) and `@vite` directives, Bootstrap 5 UI refresh.
  - `billing:interactive` console command rewritten with `#[AsCommand]`, now supporting edit/delete of invoice lines plus client/product updates.
  - New end-to-end API scenario `tests/Feature/BillingApiTest` exercising CRUD (client → product → invoice → detail) under HTTP Basic auth.
  - Seeders refreshed (2023 identifiers) and documentation synced (README FR/EN/AR + portfolio notes).
### 2022-03-14 | 9.0
- Message: Upgrade to Laravel 9.0 + PHP 8.1
- Context (from README): Laravel 9 billing suite (PHP 8.1 enum-based statuses, Vue desktop SPA, interactive artisan command) covering web back-office, REST API, desktop and console apps.
- Highlights:
  - Core bump to `laravel/framework ^9.0`, `laravel/ui ^4.0`, `guzzlehttp/guzzle ^7.4`, `spatie/laravel-ignition` with PHP 8.1 support.
  - API rewritten with `Route::apiResource`, FormRequests, JsonResources, scoped bindings, and dual snake_case / PascalCase payload support.
  - New `App\Enums\FactureStatus`, modern migrations (`foreignId`, status/payment columns), refreshed factories for every aggregate.
  - Back-office refreshed (Vue-driven invoice form), `/desktop` SPA (Vue 2 + Axios) using `desktop/api/*`, interactive console command `billing:interactive`.
  - README + history updated (FR/EN/AR) to document the four application types and new workflows.

### 2020-09-15 | 8.0
- Message: Upgrade to Laravel 8.0 + PHP >= 7.3
- Context (from README): Laravel 8.0 application (fluent HTTP client, configurable rate limiting, maintenance secrets, job batching, Mix 5) mirroring the .NET WebApiApp and WebFormsApp projects.
- Highlights:
  - Route definitions migrated to `[Controller::class, 'method']`, `RateLimiter::for('api', ...)`, and Bootstrap pagination defaults.
  - Middleware additions `TrustHosts` + `PreventRequestsDuringMaintenance`, `php artisan down --secret`, and queue batching (`Bus::batch()`).
  - Failover mail transport (SMTP -> log), Guzzle 7 HTTP client, `laravel/ui ^3.0`, and the `App\Models\User` factory-backed model.
  - Front-end refresh: Bootstrap 4.5.2, Mix 5, Vue 2.6.12, Axios 0.21 with synchronized portfolio documentation.

## 2020-03-17 | 7.0

### Billing Laravel 7.0 (PHP >= 7.2.5 refresh)
Laravel 7.0 upgrade (framework 7.0.x, Mix 5, Axios 0.19, Vue 2.6.11).

#### Highlights
- Updated dependencies (`laravel/framework ^7.0`, `fruitcake/laravel-cors`, `guzzlehttp/guzzle`, `facade/ignition`, PHPUnit 8.5) and enabled the fluent HTTP client alias.
- New mail multi-transport configuration, dedicated `config/cors.php`, session `same_site` defaulting to `lax`, and `password.confirm` middleware wiring.
- Front-end revamped around `resources/js` & `resources/sass`, Bootstrap 4.4, Laravel Mix 5, refreshed auth views.
- Documentation/portfolio refreshed to reflect the stack; tests rely on the standard bootstrap with SQLite in-memory defaults.

## 2019-09-13 | 6.0 lts

### Billing Laravel 6.0 LTS (PHP >= 7.2)
Laravel 6.0 LTS upgrade (framework 6.0.x, PHP >= 7.2, Laravel Mix 4.0, Axios 0.19, Vue 2.6.10) mirroring the .NET `WebApiApp` and `WebFormsApp` projects.

#### Highlights
- Core dependencies bumped to `laravel/framework ^6.0`, `nunomaduro/collision ^3.0`, `phpunit/phpunit ^8.0` with Composer metadata (`extra.laravel`) and removal of `beyondcode/laravel-dump-server`.
- Configuration refresh: `asset_url`, optional DynamoDB cache store, session `same_site`, mail log channel support, updated `.env.example` (`smtp.mailtrap.io`, `MAIL_LOG_CHANNEL`), `config/compile.php` removed.
- HTTP stack updates: new `App\Http\Middleware\CheckForMaintenanceMode`, reordered `Kernel` (`cache.headers`, `AuthenticateSession` priority), `.htaccess` forwarding Authorization headers, `VerifyCsrfToken` now sets the XSRF cookie.
- Testing & data scaffolding: dedicated PHPUnit bootstrap (`tests/bootstrap.php` caching config/events), class-based seeders with FK toggles, restored `database/factories/UserFactory.php`, PSR-4 test namespace.
- README notes the availability of Laravel 6 features (lazy collections, job middleware, anonymous Blade components) without further migration.

## 2019-03-07 | 5.8

### Billing Laravel 5.8 (PHP 7.3 refresh)
Laravel 5.8 upgrade (framework 5.8.*, PHP 7.3.x, Laravel Mix 4.0, Axios 0.18.1, Vue 2.6.10).

#### Highlights
- New `config/logging.php` enabling stack channels, Slack/Papertrail integration, and environment-driven `LOG_CHANNEL` / `LOG_LEVEL` (PHPUnit forces stack).
- Updated infrastructure configuration (cache/session, database, filesystems, queue) with Redis prefixes via `Str`, same_site cookies, storage links, and DATABASE_URL support.
- Password confirmation flow (`password.confirm` routes, view, validation min 8) alongside existing email verification.
- Modernised dependencies: PHP 7.3 platform, Mix 4 + sass toolchain, beyondcode dump-server, refreshed `.env.example` (AWS_ACCESS_KEY_ID, PUSHER_APP_*).

## 2018-09-19 | 5.7

### Billing Laravel 5.7 (email verification)
Laravel 5.7 refresh (framework 5.7.3, PHP 7.2.x, Laravel Mix 2.1.x, Axios 0.18, Vue 2.5.17).

#### Highlights
- Built-in email verification (`MustVerifyEmail`) with signed routes, throttling, and the `verified` middleware.
- Updated middleware aliases (`signed`, `verified`), `fideloper/proxy` 4.x, Composer scripts `@php ... --ansi`, and modernised front-end stack.
- New migration for `email_verified_at` plus the `User` model casts the timestamp to `datetime`.
- README updated with installation/testing notes (PHPUnit, curl, Mix workflows).

## 2018-03-20 | 5.5-lts

### Billing Laravel 5.5 (PHP 7.2 refresh)
Laravel 5.5 LTS upgrade (framework 5.5.39, PHP 7.2.x, Laravel Mix 1.x, Composer 1.x).

#### Highlights
- HTTP resources (`App\Http\Resources`) replace the DTO response builders while preserving the legacy JSON fields via `JsonResource::withoutWrapping()`.
- `TrustProxies` middleware and middleware priority list align the stack with the official 5.5 defaults.
- Composer now requires PHP 7.2 (`config.platform.php = 7.2.0`) and removes deprecated `artisan optimize` hooks.
- Updated installation/testing notes to reflect toolchain (PHPUnit 6, curl checks, Mix workflows).

## 2017-09-19 | 02cd66d

### Billing Laravel 5.4
Laravel 5.4 application (PHP >= 7.1.0) that mirrors the .NET projects `WebApiApp` (secured REST API) and `WebFormsApp` (invoice browsing) using MySQL.

#### Prerequisites
- PHP 7.1.x with the `openssl` extension
- Composer
- Node.js / NPM (Laravel Mix)
- MySQL 5.6+ (or compatible MariaDB)

#### Installation
1. Install the PHP dependencies:
   ```bash
   composer install
   ```
2. Copy the environment file and configure your parameters:
   ```bash
   cp .env.example .env
   ```
   Update at least `APP_KEY` (via `php artisan key:generate`), `APP_URL`, the MySQL settings (`DB_*`), and any driver-specific values (cache, queue, broadcast, ...).
3. *(Optional)* Install front-end dependencies and compile assets:
   ```bash
   npm install
   npm run dev
   ```
4. Create the database, then run migrations and seeders:
   ```bash
   php artisan migrate --seed
   ```
5. Create at least one user (table `users`) for the HTTP Basic auth required by the `api/*` routes:
   ```bash
   php artisan tinker
   >>> App\User::create(['name' => 'admin', 'email' => 'admin@example.test', 'password' => Hash::make('motdepasse')]);
   ```

#### Run
```bash
php artisan serve
```
The Web UI is available at `http://localhost:8000` with an invoice dashboard and refresh button (WebFormsApp equivalent).

#### REST API (WebApiApp equivalent)
All routes rely on HTTP Basic (`auth.basic`). JSON payloads accept PascalCase properties (`Numero`, `DateEmission`, …) just like the .NET API.

| Method & Route | Description |
| -------------- | ----------- |
| `GET /api/clients` | List customers |
| `GET /api/clients/{identifiant}` | Customer details |
| `POST /api/clients` | Create customer |
| `PUT /api/clients/{identifiant}` | Update customer |
| `DELETE /api/clients/{identifiant}` | Delete customer |
| `GET /api/produits` | List products |
| `GET /api/produits/{reference}` | Product details |
| `POST /api/produits` | Create product |
| `PUT /api/produits/{reference}` | Update product |
| `DELETE /api/produits/{reference}` | Delete product |
| `GET /api/factures` | List invoices (customer + lines) |
| `GET /api/factures/{numero}` | Invoice details |
| `POST /api/factures` | Create invoice and its lines |
| `PUT /api/factures/{numero}` | Replace invoice |
| `DELETE /api/factures/{numero}` | Delete invoice |
| `GET /api/factures/{numero}/details` | Invoice lines |
| `GET /api/factures/{numero}/details/{reference}` | Specific line |
| `POST /api/factures/{numero}/details` | Add line |
| `PUT /api/factures/{numero}/details/{reference}` | Update line |
| `DELETE /api/factures/{numero}/details/{reference}` | Remove line |

#### Functional structure
- `routes/web.php`, `routes/api.php`, `routes/console.php`, `routes/channels.php`: Laravel 5.4 split (session/CSRF-protected web routes, stateless API with 60 req/min throttle, Artisan closures, broadcast channels).
- `app/Providers/RouteServiceProvider` + `BroadcastServiceProvider`: load the additional route files and register realtime channels.
- `app/Http/Kernel.php`: `web`/`api` stacks with `ValidatePostSize`, `TrimStrings`, `ConvertEmptyStringsToNull`, `SubstituteBindings`.
- `app/Http/Controllers/Auth`: `Login/Register/Forgot/Reset` controllers wired to the 5.4 traits (authentication + reset notifications).
- `app/Models`: domain entities (`Client`, `Produit`, `Facture`, `DetailFacture`) and `App\User` using `Notifiable`.
- `resources/views`: refreshed authentication views (named routes, CSRF meta, responsive layout).
- `resources/assets` + `webpack.mix.js`: Laravel Mix (Webpack) replacing Elixir/Gulp.
- `database/migrations` & `database/seeds`: schema and sample data.

#### Tests & tools
- Quick syntax check:
  ```bash
  php -l app/Models/Client.php
  ```
- Test an endpoint:
  ```bash
  curl -u admin:motdepasse http://localhost:8000/api/factures
  ```

#### Notes
- Invoice totals are recalculated after each modification (invoices and detail lines).
- Controllers accept both PascalCase (from the .NET API) and snake_case payloads.
- The `api` middleware applies the default 60 req/min throttle.
- Migrations use InnoDB with foreign keys (`ON DELETE CASCADE` for lines).
- Notification/broadcast plumbing (Pusher, Redis, …) is ready via `Notification` and `routes/channels.php`.

## 2017-03-01 | 744833c

### Billing Laravel 5.4
Laravel 5.4 build identical to the 2017-09-19 commit. Requirements, installation steps, REST endpoints, structure, tests, and notes remain the same.

## 2016-09-13 | 1bc043e

### Billing Laravel 5.3
Laravel 5.3 application (PHP >= 7.0.0) reproducing the billing features with MySQL.

#### Prerequisites
- PHP 7.0.x with `openssl`
- Composer
- MySQL 5.6+ (or compatible MariaDB)

#### Installation
1. `composer install`
2. `cp .env.example .env` then configure `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, and generate `APP_KEY` (`php artisan key:generate`).
3. *(Optional)* Adjust other `.env` variables (cache, filesystems, queues, realtime/broadcast, notifications, etc.):
   - `BROADCAST_DRIVER` (`null`, `log`, `redis`, `pusher`, ...)
   - Credentials for `PUSHER_*`, `MEMCACHED_*`, `MAIL_*`, `AWS_*`, `MAILGUN_*`, `SES_*`, `STRIPE_SECRET`, ...
4. `php artisan migrate --seed`
5. Create an HTTP Basic user via `php artisan tinker` (same command as above).

#### Run
```bash
php artisan serve
```
Web UI: `http://localhost:8000` (invoice table + refresh button).

#### REST API
Same set of routes and descriptions as the 5.4 release.

#### Functional structure
- `routes/web.php`, `routes/api.php`, `routes/console.php`, `routes/channels.php`: Laravel 5.3 routing split (web sessions/CSRF, stateless throttled API, Artisan closures, broadcast channels).
- `app/Providers/RouteServiceProvider` + `BroadcastServiceProvider`: auto-load new route files and register channels.
- `app/Http/Kernel.php`: middleware stacks include `ValidatePostSize`, `TrimStrings`, `SubstituteBindings`.
- `app/Http/Controllers/Auth`: `Login/Register/Forgot/Reset` controllers using 5.3 traits (`AuthenticatesUsers`, `RegistersUsers`, `SendsPasswordResetEmails`, `ResetsPasswords`).
- `app/Models`: business entities plus `App\User` marked `Notifiable`.
- `app/Services/DtoMapper`: DTO/domain transformations.
- `resources/views/factures/index.blade.php`: Blade view equivalent to `Default.aspx`.
- `database/migrations` & `database/seeds`: schema and sample data.

#### Tests & tools
Identical syntax check and curl example as above.

#### Notes
Invoice totals recalculated each time; controllers accept PascalCase or snake_case; API throttle at 60 req/min; InnoDB with cascading deletes; notification/broadcast pipeline ready.

## 2016-02-15 | 1afb2d4

### Billing Laravel 5.2
Laravel 5.2 application (PHP >= 7.0.0) covering the REST API and invoice dashboard.

#### Prerequisites
- PHP 7.0.x with `openssl`
- Composer
- MySQL 5.6+ (or compatible MariaDB)

#### Installation
1. `composer install`
2. `cp .env.example .env` then define `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, and generate `APP_KEY` (`php artisan key:generate`).
3. *(Optional)* Tune `.env` for cache, queue, realtime broadcast, mail, AWS, Redis, etc.
4. `php artisan migrate --seed`
5. Create an HTTP Basic user via `php artisan tinker` (same command as above).

#### Run
```bash
php artisan serve
```

#### REST API / Structure / Tests / Notes
Same endpoints, structure (Eloquent models, `app/Http/Controllers/Api`, DTO mapping, Blade view, migrations, seeds), syntax check, curl sample, recalculation rules, PascalCase vs snake_case support, API throttling, and InnoDB cascading deletes as the 5.3 release.

## 2015-09-16 | 3d5f1d1

### Billing Laravel 5.1 LTS
Laravel 5.1 LTS port (PHP >= 5.5.9) of the billing REST API and WebForms-style UI.

- Installation identical to later versions but targeting Laravel 5.1 requirements (PHP 5.5.9+).
- REST endpoints, structure (models, API controllers, Blade view, migrations, seeds), tests, and notes match the 5.2 release.

## 2015-03-10 | 50a787f

### Billing Laravel 5.0
Initial Laravel 5.0 implementation (PHP 5.6) providing the REST API and invoice dashboard.

- Follow the same installation steps (composer install, `.env`, `php artisan key:generate`, migrations, seed, create Basic-auth user).
- REST endpoints, structure, tests, and notes remain identical to the later releases.
