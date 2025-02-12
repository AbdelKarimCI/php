# Historique du depot

Ce document présente les principaux commits du dépôt php.

## Chronologie

### 2025-02-12 | 11.2
- Message : Passage a PHP 8.4, tokens Sanctum, reporting transversal et analytics console
- Contexte (extrait du README) : Suite de facturation Laravel 11 (PHP 8.4) avec API Sanctum, onglet Rapports Vue, widgets Blade, commande billing:report et value object Money utilisant les property hooks.
- Points forts :
  - Contraintes Composer php ^8.4, configuration Sanctum complete (config/sanctum.php, guard auth:sanctum, migration personal_access_tokens, trait HasApiTokens, middleware stateful).
  - Nouveau App\Services\Billing\BillingReportService alimente /api/reports/summary, l'onglet Rapports du desktop, le dashboard /home et la commande CLI.
  - Application bureau Vue enrichie d'un quatrieme onglet avec filtres de periode, cartes KPI, top clients/produits et liste des factures recentes.
  - Commande Artisan php artisan billing:report basee sur Laravel Prompts (options --from, --to, --json) pour exploiter les analytics en ligne de commande.
  - Demonstration des property hooks PHP 8.4 via App\ValueObjects\Money integre dans FactureService et le modele Facture.
  - Tests actualises (BillingApiTest en Sanctum) et nouveaux scenarios (BillingReportTest, BillingReportCommandTest), documentation README/historiques synchronisee.

### 2024-04-24 | 11.0
- Message : Passage à Laravel 11 + PHP 8.3 (service de domaine, commande CRUD, santé, tests supplémentaires)
- Contexte (extrait du README) : Suite de facturation Laravel 11 (PHP 8.3, service FactureService mutualisé, Vite 5, console interactive et scriptable) couvrant web, API, bureau et console.
- Points forts :
  - Mise à jour du cœur vers PHP ^8.3 et `laravel/framework ^11.0`, adoption du bootstrap `Application::configure`, nouveaux `public/index.php` / `artisan`, route `/health` et `.env.example` enrichi (locale, fuseau, Vite, session/logs).
  - Dépendances Composer/NPM actualisées (Vite 5, `laravel-vite-plugin ^1.0`, Bootstrap 5.3, Sass 1.71, Guzzle 7.9, Collision 8, Ignition 3, PHPUnit 10.5) avec paramétrage `LOG_STACK` et `SESSION_ENCRYPT`.
  - Service `App\Services\Billing\FactureService` mutualisant la création/mise à jour des factures (transactions, normalisation des lignes, recalcul des totaux) pour le web, l’API, le desktop et la console.
  - Nouvelle commande `php artisan billing:crud` couvrant l’intégralité du CRUD (clients, produits, factures, détails) via charges utiles JSON ; commande interactive `billing:interactive` conservée.
  - Suite de tests renforcée (`tests/Unit/FactureServiceTest`, `tests/Feature/BillingCrudCommandTest`), documentation README/portfolio mise à jour (FR/EN/AR) et publication d’un endpoint de santé JSON.

### 2023-04-18 | 10.0
- Message : Montée de version Laravel 10 + PHP 8.2 (Vite, Bootstrap 5, console enrichie, tests API)
- Contexte (extrait du README) : Suite de facturation Laravel 10 (Vite + Bootstrap 5, enum PHP 8.2, SPA bureau Vue, commande artisan étendue) couvrant back-office, API, bureau et console.
- Points forts :
  - Migration vers PHP ^8.2 et `laravel/framework ^10.0` avec mise à jour des dépendances (`laravel/ui ^4.2`, `guzzlehttp/guzzle ^7.7`, `spatie/laravel-ignition ^2.0`, PHPUnit 10).
  - Passage de Laravel Mix à Vite (`laravel-vite-plugin`), assets ESM (`resources/js/app.js`, `resources/js/desktop.js`) et vues `@vite`, adoption de Bootstrap 5.
  - Commande artisan `billing:interactive` modernisée (`#[AsCommand]`) : édition/suppression des lignes, mise à jour clients/produits, suppression facture.
  - Nouveau test `tests/Feature/BillingApiTest` couvrant CRUD complet (client → produit → facture → détail) via API authentifiée.
  - Seeders clients/produits remis à jour (références 2023) et README/documentation synchronisés (FR/EN/AR + portfolio).
### 2022-03-14 | 9.0
- Message : Mise à niveau vers Laravel 9.0 + PHP 8.1
- Contexte (extrait du README) : Suite de facturation Laravel 9 (statuts basés sur des enums PHP 8.1, SPA de bureau Vue, commande artisan interactive) couvrant le back-office web, l’API REST, ainsi que les applications de bureau et console.
- Points forts :
  - Montée de version du cœur vers `laravel/framework ^9.0`, `laravel/ui ^4.0`, `guzzlehttp/guzzle ^7.4`, `spatie/laravel-ignition`, avec prise en charge de PHP 8.1.
  - API réécrite avec `Route::apiResource`, des FormRequests, des JsonResources, des scoped bindings et une compatibilité simultanée avec des charges utiles snake_case et PascalCase.
  - Nouveau `App\Enums\FactureStatus`, migrations modernisées (`foreignId`, colonnes de statut/paiement) et factories rafraîchies pour chaque agrégat.
  - Back-office remis à neuf (formulaire de facture propulsé par Vue), SPA `/desktop` (Vue 2 + Axios) utilisant `desktop/api/*`, commande console interactive `billing:interactive`.
  - README et historique mis à jour (FR/EN/AR) pour documenter les quatre types d’applications et les nouveaux flux de travail.

### 2020-09-15 | 8.0
- Message : Passage a Laravel 8.0 + PHP >= 7.3
- Contexte (extrait du README) : Application Laravel 8.0 (HTTP client fluent, rate limiter personnalise, maintenance avec secret, job batching, Mix 5) reproduisant les projets .NET `WebApiApp` et `WebFormsApp`.
- Points cles du README :
  - Routes modernisees via `[Controller::class, 'methode']`, activation de `RateLimiter::for('api', ...)` et pagination Bootstrap 4 par defaut.
  - Middleware `TrustHosts`, `PreventRequestsDuringMaintenance`, secrets `php artisan down --secret` et support des batchs de jobs `Bus::batch()`.
  - Mail failover (SMTP -> log), client HTTP fluent propulse par Guzzle 7, dependance `laravel/ui ^3.0` et modele `App\Models\User` avec `HasFactory`.
  - Front-end mis a niveau (Bootstrap 4.5.2, Mix 5, Vue 2.6.12, Axios 0.21) et documentation portfolio synchronisee.

### 2020-03-17 | 7.0
- Message : Passage à Laravel 7.0 + PHP >= 7.2.5
- Contexte (extrait du README) : Application Laravel 7.0 (Mix 5, Axios 0.19, Vue 2.6.11, client HTTP fluide) reproduisant les projets .NET `WebApiApp` et `WebFormsApp`.
- Points clés du README :
  - Mise à jour des dépendances (`laravel/framework ^7.0`, `fruitcake/laravel-cors`, `guzzlehttp/guzzle`, `facade/ignition`, PHPUnit 8.5) et ajout de l’alias HTTP client.
  - Nouvelle configuration mail multi-transport, fichier `config/cors.php`, sessions `same_site` en `lax`, middleware `password.confirm`.
  - Front-end restructuré (`resources/js`, `resources/sass`) avec Bootstrap 4.4, Mix 5, scripts NPM mis à jour et vues d’authentification modernisées.
  - Tests nettoyés (suppression du bootstrap custom, configuration SQLite mémoire) et documentation rafraîchie (nouveau README + portfolio).

### 2019-09-13 | 6.0-lts
- Message : Passage a Laravel 6.0 LTS + PHP >= 7.2
- Contexte (extrait du README) : Application Laravel 6.0 (SemVer LTS, Mix 4.0, Axios 0.19, Vue 2.6.10) reproduisant les projets .NET `WebApiApp` et `WebFormsApp`.
- Points cles du README :
  - Migration du coeur vers `laravel/framework ^6.0`, `nunomaduro/collision ^3.0`, `phpunit ^8.0`, retrait de `beyondcode/laravel-dump-server`, scripts Composer `--ansi` et meta `extra.laravel`.
  - Configurations actualisees (`asset_url`, cache DynamoDB, session `same_site`, mail `MAIL_LOG_CHANNEL`, suppression de `config/compile.php`), `.env.example` ajuste (`smtp.mailtrap.io`).
  - Infrastructure modernisee : middleware `CheckForMaintenanceMode`, `Kernel` reordonne (`cache.headers`, priorite `AuthenticateSession`), `.htaccess` gerant l'entete Authorization, `VerifyCsrfToken` publie le cookie XSRF.
  - Tests et seeds : bootstrap PHPUnit dedie (`tests/bootstrap.php`), factories/doctrine reactives (`database/factories/UserFactory.php`), seeders en appels classes avec suspension des clefs et `composer.json` sans `platform`.

### 2019-03-07 | HEAD
- Message : Passage a Laravel 5.8 + PHP 7.3
- Contexte (extrait du README) : Application Laravel 5.8 (framework 5.8.*, Mix 4, Axios 0.18.1, Vue 2.6.10).
- Points cles du README :
  - Nouveau fichier `config/logging.php`, support `LOG_CHANNEL`/`LOG_LEVEL`, canaux Slack et Papertrail.
  - Mise a jour des configs cache/session/filesystems/database/queue (prefix Redis via `Str`, option same_site, liens `storage:link`).
  - Confirmation du mot de passe (`password.confirm`) et vue dediee, validator min 8, `Auth::routes` conserve la verification e-mail.
  - Dependances actualisees (PHP 7.3, Mix 4, Vue 2.6, dump-server) et `.env.example` modernise (AWS_ACCESS_KEY_ID, PUSHER_APP_*).

### 2018-09-19 | 5.7
- Message : Passage a Laravel 5.7 + verification d'e-mail
- Contexte (extrait du README) : Application Laravel 5.7 (framework 5.7.3, Mix 2.1.x, Axios 0.18, Vue 2.5.17).
- Points cles du README :
  - Verification d'adresse e-mail (`MustVerifyEmail`) avec routes signees (`signed`) et middleware `verified`.
  - `fideloper/proxy` 4.x, scripts Composer `@php ... --ansi`, dependances front alignees sur Laravel Mix 2.1.x.
  - Migration `email_verified_at` et modele `User` caste en `datetime`.
  - Documentation mise a jour (install, tests, notes).

### 2018-03-20 | 5.5-lts
- Message : Mise a jour Laravel 5.5 (LTS) + PHP 7.2
- Contexte (extrait du README) : Application Laravel 5.5 LTS (compatible PHP >= 7.2.0) qui reproduit les projets .NET `WebApiApp` et `WebFormsApp` (framework 5.5.39, Mix 1.x, PHP 7.2).
- Points cles du README :
  - API Resources pour serialiser les reponses JSON sans modifier le format historique (`JsonResource::withoutWrapping()`).
  - Middleware `TrustProxies`, priorite des middleware et scripts Composer alignes sur Laravel 5.5.
  - `composer.json` force PHP 7.2 (`config.platform.php = 7.2.0`) et supprime `artisan optimize`.
  - Documentation mise a jour (install, tests, notes).

### 2017-09-19 | 02cd66d
- Message : Migration vers Laravel 5.5 (LTS)
- Contexte (extrait du README) : Application Laravel 5.4 (compatible PHP >= 7.1.0) reproduisant les fonctionnalites des projets .NET `WebApiApp` (API REST securisee) et `WebFormsApp` (consultation des factures) en s'appuyant sur MySQL.
- Points clés du README :
  - PHP 7.1.x avec l'extension `openssl`
  - Composer
  - Node.js / NPM (Laravel Mix)
  - MySQL 5.6+ (ou MariaDB compatible)
  - `routes/web.php`, `routes/api.php`, `routes/console.php`, `routes/channels.php` : decoupage Laravel 5.4 (routes web avec sessions/CSRF, API stateless avec throttling 60 req/min, commandes Artisan declarees par closure, canaux de broadcast).

### 2017-03-01 | 744833c
- Message : Migration Laravel 5.4
- Contexte (extrait du README) : Application Laravel 5.4 (compatible PHP >= 7.1.0) reproduisant les fonctionnalites des projets .NET `WebApiApp` (API REST securisee) et `WebFormsApp` (consultation des factures) en s'appuyant sur MySQL.
- Points clés du README :
  - PHP 7.1.x avec l'extension `openssl`
  - Composer
  - Node.js / NPM (Laravel Mix)
  - MySQL 5.6+ (ou MariaDB compatible)
  - `routes/web.php`, `routes/api.php`, `routes/console.php`, `routes/channels.php` : decoupage Laravel 5.4 (routes web avec sessions/CSRF, API stateless avec throttling 60 req/min, commandes Artisan declarees par closure, canaux de broadcast).

### 2016-09-13 | 1bc043e
- Message : Passer ├á Laravel 5.3
- Contexte (extrait du README) : Application Laravel 5.4 (compatible PHP >= 7.1.0) reproduisant les fonctionnalites des projets .NET `WebApiApp` (API REST securisee) et `WebFormsApp` (consultation des factures) en s'appuyant sur MySQL.
- Points clés du README :
  - PHP 7.1.x avec l'extension `openssl`
  - Composer
  - Node.js / NPM (Laravel Mix)
  - MySQL 5.6+ (ou MariaDB compatible)
  - `routes/web.php`, `routes/api.php`, `routes/console.php`, `routes/channels.php` : decoupage Laravel 5.4 (routes web avec sessions/CSRF, API stateless avec throttling 60 req/min, commandes Artisan declarees par closure, canaux de broadcast).

### 2016-02-15 | 1afb2d4
- Message : Passer ├á Laravel 5.2
- Contexte (extrait du README) : Application Laravel 5.4 (compatible PHP >= 7.1.0) reproduisant les fonctionnalites des projets .NET `WebApiApp` (API REST securisee) et `WebFormsApp` (consultation des factures) en s'appuyant sur MySQL.
- Points clés du README :
  - PHP 7.1.x avec l'extension `openssl`
  - Composer
  - Node.js / NPM (Laravel Mix)
  - MySQL 5.6+ (ou MariaDB compatible)
  - `routes/web.php`, `routes/api.php`, `routes/console.php`, `routes/channels.php` : decoupage Laravel 5.4 (routes web avec sessions/CSRF, API stateless avec throttling 60 req/min, commandes Artisan declarees par closure, canaux de broadcast).

### 2015-09-16 | 3d5f1d1
- Message : Passer ├á Laravel 5.1 (LTS)
- Contexte (extrait du README) : Application Laravel 5.4 (compatible PHP >= 7.1.0) reproduisant les fonctionnalites des projets .NET `WebApiApp` (API REST securisee) et `WebFormsApp` (consultation des factures) en s'appuyant sur MySQL.
- Points clés du README :
  - PHP 7.1.x avec l'extension `openssl`
  - Composer
  - Node.js / NPM (Laravel Mix)
  - MySQL 5.6+ (ou MariaDB compatible)
  - `routes/web.php`, `routes/api.php`, `routes/console.php`, `routes/channels.php` : decoupage Laravel 5.4 (routes web avec sessions/CSRF, API stateless avec throttling 60 req/min, commandes Artisan declarees par closure, canaux de broadcast).

### 2015-03-10 | 50a787f
- Message : Facturation Laravel 5.0
- Contexte (extrait du README) : Application Laravel 5.4 (compatible PHP >= 7.1.0) reproduisant les fonctionnalites des projets .NET `WebApiApp` (API REST securisee) et `WebFormsApp` (consultation des factures) en s'appuyant sur MySQL.
- Points clés du README :
  - PHP 7.1.x avec l'extension `openssl`
  - Composer
  - Node.js / NPM (Laravel Mix)
  - MySQL 5.6+ (ou MariaDB compatible)
  - `routes/web.php`, `routes/api.php`, `routes/console.php`, `routes/channels.php` : decoupage Laravel 5.4 (routes web avec sessions/CSRF, API stateless avec throttling 60 req/min, commandes Artisan declarees par closure, canaux de broadcast).

