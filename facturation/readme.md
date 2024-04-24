# Facturation Laravel 11

Suite de facturation complète construite avec PHP 8.3 et Laravel 11.0. Le même domaine métier est décliné en quatre applications : back‑office web, API REST, « bureau » embarqué dans le navigateur et outils console. L’objectif est de montrer l’ensemble des cas d’utilisation de l’écosystème Laravel 2024 tout en restant dans la stack historique du dépôt.

## Panorama rapide
- **Back-office web** : Blade + Bootstrap 5 + Vite, formulaires dynamiques et calcul des totaux en direct.
- **API REST** : `Route::apiResource`, FormRequest + JsonResource, filtrage par statut/période et binding sur les identifiants métier.
- **Application bureau** : Vue 2 + Axios montée sur `desktop/api/*`, prête à être empaquetée (Tauri/Electron) si besoin.
- **Console** : deux commandes complémentaires `billing:interactive` (assistant SymfonyStyle) et `billing:crud` (CRUD scriptable) couvrant clients, produits, factures et lignes de détail.

## Nouveautés 2024‑04
- Migration complète vers **PHP 8.3** et **Laravel 11.0** (bootstrap fluide, nouveau `Application::configure`, `handleRequest()` et `handleCommand()`).
- Remise à niveau des dépendances : `guzzlehttp/guzzle ^7.9`, `laravel-vite-plugin ^1.0`, Vite 5, Bootstrap 5.3, Sass 1.71, Collision 8, Ignition 3, PHPUnit 10.5.
- Introduction du service de domaine `App\Services\Billing\FactureService` partagé par le web, l’API, le desktop et la console (transactions + recalcul des totaux).
- Nouvelle commande `php artisan billing:crud` pour automatiser tous les CRUD (JSON en paramètre, support des détails de facture).
- Routes santé (`/health`), `.env.example` enrichi (locale, timezone, variables Vite), logging empilable (`LOG_STACK`), session paramétrable (`SESSION_ENCRYPT`, `SESSION_PATH`).
- Jeux de tests renforcés : `tests/Unit/FactureServiceTest.php` et `tests/Feature/BillingCrudCommandTest.php` s’ajoutent au scénario API existant.

## Stack applicative
### Backend
- Laravel 11, `Route::scopeBindings()`, guard email vérifié, enum `App\Enums\FactureStatus` persistant (`etat`, `date_paiement`).
- Requests unifiées (`BillingFormRequest`) compatibles snake_case / PascalCase grâce au mapper historique.
- Seeders synchronisés (`ClientTableSeeder`, `ProduitTableSeeder`, `FactureTableSeeder`) pour disposer d’un environnement de démo complet.

### Front / Desktop
- Compilation Vite 5 (`@vite('resources/js/...')`), CSS Bootstrap 5.3, Vue 2.7 avec plugin officiel Vite.
- L’application bureau (`resources/js/components/DesktopApp.vue`) gère création clients/produits, factures, marquage payée et consultation de lignes via API dédiée.

### Console
- `php artisan billing:interactive` : navigation guidée, transactions automatiques, recalcul total, prompts sécurisés.
- `php artisan billing:crud` : appel scriptable (JSON) couvrant `clients|produits|factures|details` avec actions `list|show|create|update|delete`.

## Installation
```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
npm install
```
- **Mode développement** : `npm run dev` + `php artisan serve`
- **Build production** : `npm run build`

> L’API REST exploite l’authentification HTTP Basic par défaut. Créez un utilisateur (`php artisan tinker`) ou adaptez la stratégie de sécurité selon vos besoins.

## Points d’accès principaux
- Back-office : `http://localhost:8000/factures` (auth + e‑mail vérifié).
- Bureau : `http://localhost:8000/desktop` (sesssion + CSRF).
- API REST : `http://localhost:8000/api/*` (HTTP Basic).
- Santé : `http://localhost:8000/health`.

## API REST (extraits)
| Méthode | Route | Description |
| ------- | ----- | ----------- |
| `GET /api/clients` | Liste paginée filtrable (`?search=`). |
| `POST /api/clients` | Création client (identifiant métier, nom, email). |
| `PUT /api/clients/{identifiant}` | Mise à jour par identifiant métier (scope binding). |
| `GET /api/produits` | Catalogue produits. |
| `POST /api/produits` | Création produit (référence unique, prix HT). |
| `GET /api/factures` | Filtrage par statut, client, période (`?status=&client=&from=&to=`). |
| `POST /api/factures` | Création factures + lignes (détails normalisés automatiquement). |
| `PUT /api/factures/{numero}` | Mise à jour transactionnelle + recalcul total. |
| `DELETE /api/factures/{numero}` | Suppression. |
| `GET /api/factures/{numero}/details` | Consultation des lignes (binding scellé). |
| `POST /api/factures-status/options` | Options d’énumération (valeur + libellé). |

## Console
```bash
php artisan billing:crud clients list
php artisan billing:crud factures create --data='{"numero":"FA-CLI-001","client_id":1,"date_emission":"2024-04-24","details":[{"produit_reference":"PR001","quantite":2,"prix_unitaire":120}]}' 
php artisan billing:interactive
```
Les deux commandes partagent `FactureService` afin de garantir des totaux cohérents après chaque mutation.

## Tests & qualité
```bash
php artisan test          # PHPUnit 10.5 + Collision 8
php artisan billing:crud clients list --help
```
Tests notables :
- `tests/Feature/BillingApiTest` : cycle complet Client → Produit → Facture → Détail → Suppression via API authentifiée.
- `tests/Feature/BillingCrudCommandTest` : validation du CRUD console scriptable.
- `tests/Unit/FactureServiceTest` : vérification métier (création/mise à jour + recalcul).

## Notes
- `FactureService` centralise la normalisation/synchronisation des détails pour tous les canaux.
- Les messages flash, ressources JSON et vues ont été harmonisés (accents corrigés, Bootstrap 5).
- `.env.example` inclut désormais locale, fuseau horaire, variables Vite et paramètres session/logs.
- `routes/health.php` expose un statut JSON (`status`, `timestamp`, `app`). 

> Astuce : le dossier `portfolio` contient la documentation transversale. Seules les sections relatives à ce dépôt doivent être mises à jour.
