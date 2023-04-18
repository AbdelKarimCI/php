# Facturation Laravel 10.0

Suite de facturation complète propulsée par PHP 8.2 et Laravel 10. Elle illustre quatre modes d'exécution autour du même domaine métier : back-office web, API REST, application « bureau » embarquée dans le navigateur et outils console.

- interface web (Blade + Bootstrap 5 + Vite) pour gérer clients, produits, factures et lignes de détail ;
- API REST riche (resources JSON, FormRequest, route model binding sur identifiants métier, réponses camel/snake/pascal via le `DtoMapper`) ;
- application bureau (`/desktop`) construite avec Vue 2 + Axios sur des endpoints dédiés `desktop/api/*` ;
- console `php artisan billing:interactive` couvrant désormais navigation, mise à jour et suppression des lignes de facture.

Les statuts utilisent toujours l’`enum` PHP `App\Enums\FactureStatus` persisté via les colonnes `etat` et `date_paiement`.

## Nouveautés
- Montée de version vers PHP ^8.2 et `laravel/framework ^10.0` (avec `laravel/ui ^4.2`, `guzzlehttp/guzzle ^7.7`, `spatie/laravel-ignition ^2.0`, PHPUnit 10).
- Migration de Laravel Mix vers Vite + `laravel-vite-plugin` et adoption de Bootstrap 5 (bundle Popper intégré, composants modernisés).
- Assets refactorés en modules ES (`resources/js/app.js`, `resources/js/desktop.js`, bootstrap JS/Vite) et `@vite` dans les vues.
- Commande artisan `billing:interactive` réécrite avec attribut `#[AsCommand]`, édition/suppression des lignes, mise à jour des clients/produits et gestion complète des factures.
- Nouveaux jeux de données (`ClientTableSeeder`, `ProduitTableSeeder`) couvrant davantage de cas d’usage et synchronisés avec les références API.
- Ajout d’un test de recette `tests/Feature/BillingApiTest` simulant le cycle de vie complet Client → Produit → Facture → Detail via l’API (Basic auth).

## Prérequis
- PHP 8.2 avec `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`.
- Composer 2.x.
- Node.js 18+ et npm pour la toolchain Vite.
- MySQL 5.7+ ou MariaDB équivalent.

## Installation
```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run dev   # Vite en mode développement
# npm run build pour générer les assets de production
```

Créer un utilisateur HTTP Basic / session pour accéder à l’API ou au back-office :
```bash
php artisan tinker
>>> App\Models\User::create([
...     'name' => 'admin',
...     'email' => 'admin@example.test',
...     'password' => 'secret-password',
... ]);
```

### Lancement
```bash
php artisan serve
```
- Back-office : `http://localhost:8000/factures` (authentification requise, email vérifié recommandé).
- SPA bureau : `http://localhost:8000/desktop` (session + CSRF).
- API REST : `http://localhost:8000/api/*` (HTTP Basic ou jetons historiquement configurés).

## Périmètre fonctionnel
### Web back-office
- CRUD complet clients / produits / factures, gestion détaillée des lignes et recalcul automatique des totaux.
- Statuts matérialisés par badges Bootstrap 5 (`Brouillon`, `Envoyée`, `Payée`, `Annulée`).
- Formulaire Vue autonome pour composer les factures (ajout/retrait dynamique de lignes, calcul des totaux, compatibilité clavier).

### API REST
- `Route::apiResource` + scoped bindings (`Client::getRouteKeyName()` → identifiant, etc.).
- Resources unifiées (`ClientResource`, `ProduitResource`, `FactureResource`, `DetailFactureResource`) compatibles avec les charges utiles héritées (.NET).
- Validation `FormRequest` acceptant aussi bien snake_case que PascalCase grâce au `DtoMapper`.
  ```bash
  curl -u admin:secret -H "Content-Type: application/json" \
       -d '{"Numero":"FA-2023-010","Client_Id":1,"Details":[{"ProduitReference":"PRD001","Quantite":2,"PrixUnitaire":1200}]}' \
       http://localhost:8000/api/factures
  ```

| Méthode & route                 | Description                                                  |
| ------------------------------- | ------------------------------------------------------------ |
| `GET /api/clients`              | Liste paginée des clients                                   |
| `POST /api/clients`             | Création ou mise à jour de clients (SEE API)                |
| `GET /api/produits`             | Liste des produits                                          |
| `POST /api/produits`            | Création d’un produit                                       |
| `GET /api/factures`             | Liste filtrable par statut/client/période                   |
| `POST /api/factures`            | Création d’une facture et de ses lignes                     |
| `PUT /api/factures/{numero}`    | Mise à jour complète (statut, lignes, dates)                |
| `DELETE /api/factures/{numero}` | Suppression de facture                                      |
| `GET /api/factures/{numero}/details` | Lignes pour une facture donnée                         |

### Bureau interactif (`/desktop`)
- Vue 2 + Axios (entrée unique `resources/js/desktop.js` via Vite).
- Tableaux clients/produits/factures, formulaires simplifiés, actions rapides (marquer payée, afficher lignes).
- Endpoints dédiés `desktop/api/*` réutilisant la logique REST (session + CSRF).

### Console
```
php artisan billing:interactive
```
Fonctionnalités : lister / créer / modifier / supprimer clients et produits, créer des factures multi-lignes, ajouter/supprimer une ligne existante, marquer une facture payée, supprimer une facture. L’assistant s’appuie sur `SymfonyStyle` pour une navigation fluide et sur des transactions pour garantir le recalcul des totaux.

## Tests et vérifications
```bash
php artisan test
php artisan billing:interactive --help
npm run build && php artisan migrate --seed
```
Le test `tests/Feature/BillingApiTest` reproduit un cycle complet (client → produit → facture → détails → suppression) via l’API authentifiée en Basic.

## Notes
- Les totaux de facture sont recalculés après chaque mutation via `Facture::recalculateTotal()`.
- Les resources conservent la compatibilité ascendante (clés PascalCase héritées du legacy .NET).
- `Route::scopeBindings()` garantit la cohérence des liaisons enfant (facture/detail).
- Les seeders fournissent des statuts représentatifs (`Paid`, `Sent`, `Draft`, `Cancelled`) pour l’ensemble des applications.
