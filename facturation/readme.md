# Facturation Laravel 9.0

Application de facturation mise à jour pour PHP 8.1 et Laravel 9. Elle rassemble quatre types d’applications autour du même domaine métier :

- interface web back-office (Blade + Bootstrap 4) pour gérer clients, produits, factures et lignes.
- API REST modernisée (resources JSON, validation FormRequest, route model binding sur identifiants métiers).
- application bureau dans le navigateur (`/desktop`) construite avec Vue 2 + Axios consommant des endpoints dédiés.
- outil console `php artisan billing:interactive` pour administrer les données depuis le terminal.

Les statuts de facture utilisent un `enum` PHP 8.1 (`App\Enums\FactureStatus`) et sont persistés en base (`etat`, `date_paiement`).

## Nouveautés
- Compatibilité PHP ^8.1 et framework `laravel/framework ^9.0` (`laravel/ui ^4.0`, `guzzlehttp/guzzle ^7.4`, `spatie/laravel-ignition`).
- Modèles enrichis (`HasFactory`, casts typés, clé de routage sur les attributs métiers) et nouvelles factories pour tous les agrégats.
- Migrations modernisées (`foreignId`, cascade/restrict explicites) + ajout des colonnes `etat` / `date_paiement`.
- API réécrite avec `apiResource`, `FormRequest`, `JsonResource` et `Route::scopeBindings()` (prise en charge snake_case / PascalCase via `DtoMapper`).
- Vue dynamique pour la saisie de facture (`resources/js/components/FactureForm.vue`) et bureau interactif (`DesktopApp.vue`).
- Groupe de routes `desktop/api/*` protégé par session (auth + verified) pour le SPA Vue.
- Commande artisan interactive couvrant CRUD complet et création de facture multi-lignes.
- README et historiques revisités (FR/EN/AR) + navigation Bootstrap adaptée aux nouveaux écrans.

## Prérequis
- PHP 8.1 avec extensions `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`.
- Composer 2.x.
- Node.js 14+ et npm pour compiler les assets (Laravel Mix 6).
- MySQL 5.7+ ou MariaDB équivalent.

## Installation
```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run dev # ou npm run build pour la production
```

Créez un utilisateur HTTP Basic / session pour accéder à l’API ou au back-office :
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
- Web back-office : `http://localhost:8000/factures` (auth + email vérifiée recommandée).
- SPA bureau : `http://localhost:8000/desktop`.
- API REST : `http://localhost:8000/api/*` (HTTP Basic ou comptes API historiques).

## Applications incluses
### Web back-office
- CRUD complet clients/produits/factures + gestion détaillée des lignes avec recalcul automatique des totaux.
- Statuts visualisés via badges (`Brouillon`, `Envoyée`, `Payée`, `Annulée`).
- Formulaire Vue autonome pour composer les factures (ajout/retrait dynamique de lignes, calcul des totaux).

### API REST
- `Route::apiResource` avec route-model binding (`Client::getRouteKeyName()` => identifiant, etc.).
- Réponses uniformisées grâce aux resources (`ClientResource`, `ProduitResource`, `FactureResource`, `DetailFactureResource`).
- Validation `FormRequest` (admission snake_case / PascalCase). Un exemple ?
  ```bash
  curl -u admin:secret -H "Content-Type: application/json" \
       -d '{"Numero":"FA-2022-001","Client_Id":1,"Details":[{"ProduitReference":"PR001","Quantite":2,"PrixUnitaire":199}]}' \
       http://localhost:8000/api/factures
  ```

| Méthode & route | Description |
| --------------- | ----------- |
| `GET /api/clients` | Liste paginée des clients |
| `POST /api/clients` | Création d’un client |
| `GET /api/produits` | Liste des produits |
| `POST /api/produits` | Création d’un produit |
| `GET /api/factures` | Liste paginée (filtrable par statut/client/date) |
| `POST /api/factures` | Création d’une facture et de ses lignes |
| `PUT /api/factures/{numero}` | Mise à jour intégrale (statut, lignes, dates) |
| `DELETE /api/*` | Suppression des entités |
| `GET /api/factures/{numero}/details` | Lignes de la facture |

### Bureau interactif (`/desktop`)
- Vue 2 + Axios (assets compilés via `resources/js/desktop.js`).
- Tableaux clients/produits/factures, formulaires simplifiés, actions rapides (marquer payé, afficher lignes).
- Endpoints dédiés `desktop/api/*` (session + CSRF) réutilisant la logique API.

### Console
```
php artisan billing:interactive
```
Fonctions : lister/ajouter/supprimer clients et produits, créer une facture multi-lignes, marquer une facture payée. Utilise `SymfonyStyle` pour une navigation fluide.

## Tests et vérifications
```bash
php artisan test           # si vous ajoutez vos propres tests
php -l app/Models/Facture.php
php artisan billing:interactive --help
```

## Notes
- Totaux de facture recalculés après chaque mutation (`Facture::recalculateTotal`).
- Les ressources conservent la compatibilité ascendante (clés PascalCase du legacy .NET conservées en miroir).
- `Route::scopeBindings()` garantit la cohérence des liaisons enfant (detail + facture).
- Pensez à importer `database/seeders` pour disposer d’un jeu de données illustrant tous les statuts.
