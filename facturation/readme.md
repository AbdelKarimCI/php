# Facturation Laravel 11 (PHP 8.4 ready)

Suite de facturation full-stack construite en PHP 8.4 et Laravel 11. Elle couvre le meme domaine metier (clients, produits, factures, lignes) via back-office web, API REST securisee Sanctum, application bureau Vue, commandes Artisan et tableau de bord analytique.

## Panorama 2025
- Back-office web : Blade + Bootstrap 5 + Vite avec formulaire facture dynamique et rapport /home.
- API REST : Route::apiResource, FormRequest/JsonResource, authentification Sanctum (POST/DELETE /api/auth/token), reporting /api/reports/summary.
- Application bureau : Vue 2.7 (Vite) onglets Clients/Produits/Factures/Rapports consommant desktop/api/*.
- Console : commandes billing:crud, billing:interactive (SymfonyStyle) et billing:report (Laravel Prompts, sortie JSON).
- Services partages : FactureService transactionnel et BillingReportService.
- PHP 8.4 : value object App\\ValueObjects\\Money avec property hooks pour normaliser les montants.

## Nouveautes 2025-02
- Bascule composer sur PHP ^8.4, configuration Sanctum (guard auth:sanctum, HasApiTokens, migration personal_access_tokens, config sanctum.php).
- BillingReportService mutualise les KPI (HT cumule, encours, top clients/produits, factures recentes) exposes via API, desktop et Blade.
- Onglet Rapports dans l'application bureau avec filtres de periode, cartes KPI, tableaux top clients/produits, liste des factures recentes.
- Tableau de bord /home affichant les memes indicateurs.
- Commande php artisan billing:report (options --from/--to/--json) basee sur Laravel Prompts.
- Suite de tests etendue : BillingApiTest (Sanctum), BillingReportTest, BillingReportCommandTest.
- Integration de Money (property hooks PHP 8.4) dans FactureService et le modele Facture.

## Stack applicative
### Backend
- Laravel 11 avec Application::configure, Route::scopeBindings, enums PHP.
- FormRequests unifiees (snake_case / PascalCase) et JsonResources normalisees.
- Services FactureService, BillingReportService, value object Money.
- Authentification Sanctum (config/sanctum.php, middleware EnsureFrontendRequestsAreStateful, migration tokens).

### Front / Desktop
- Vite 5, Bootstrap 5.3, Vue 2.7 (resources/js/app.js et desktop.js).
- DesktopApp.vue gere CRUD complet + reporting via endpoints desktop/api/*.

### Console
- billing:crud : CRUD scriptable (clients, produits, factures, details).
- billing:interactive : assistant CLI avec navigation guidee.
- billing:report : resume analytique, sortie tableau ou JSON, options de periode.

## Installation
`
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
npm install
`
- Developpement : 
pm run dev + php artisan serve
- Production : 
pm run build

Variables .env : SANCTUM_STATEFUL_DOMAINS, SANCTUM_EXPIRATION pour ajuster les tokens.

## Authentification API (Sanctum)
1. Creer un utilisateur (interface ou tinker).
2. Generer un token :
`
curl -X POST http://localhost:8000/api/auth/token \
     -H "Accept: application/json" \
     -d "email=api@example.test" \
     -d "password=secret" \
     -d "device_name=cli"
`
3. Utiliser Authorization: Bearer <token>.
4. Revoquer le token : DELETE /api/auth/token.

## Points d acces
- Dashboard : http://localhost:8000/home
- Back-office : http://localhost:8000/factures
- Bureau : http://localhost:8000/desktop
- API REST : http://localhost:8000/api/*
- Reporting : GET /api/reports/summary
- Sante : http://localhost:8000/health

## API REST (extraits)
- POST /api/auth/token : emission token Sanctum.
- DELETE /api/auth/token : revocation du token courant.
- GET /api/clients : liste paginee filtrable (?search=).
- POST /api/clients : creation client (identifiant metier, nom, email).
- PUT /api/clients/{identifiant} : mise a jour via identifiant metier.
- GET /api/produits : catalogue produits.
- POST /api/produits : creation produit (reference unique, prix HT).
- GET /api/factures : filtre statut/client/periode (?status=&client=&from=&to=).
- POST /api/factures : creation facture + lignes normalisees.
- GET /api/factures/{numero}/details : detail lignes.
- GET /api/reports/summary : KPI agreges et top clients/produits.

## Console
- php artisan billing:crud clients list
- php artisan billing:interactive
- php artisan billing:report --from=2024-10-01 --to=2024-12-31
- php artisan billing:report --json

## Tests & qualite
- php artisan test
- BillingApiTest (Sanctum), BillingReportTest, BillingReportCommandTest, BillingCrudCommandTest, FactureServiceTest.

## Notes
- Money illustre les property hooks PHP 8.4 pour garantir la precision des montants.
- BillingReportService centralise les agregations pour tous les canaux.
- La documentation portfolio ne doit mettre a jour que la section « php ».
