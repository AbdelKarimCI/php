## Facturation Laravel 7.0

Application Laravel 7 (sortie 2020-03-03) reproduisant les projets .NET `WebApiApp` (API REST sécurisée) et `WebFormsApp` (consultation des factures) sur MySQL. Cette montée de version exploite les briques publiées au 17 mars 2020 : framework 7.0.x, PHP >= 7.2.5, PHPUnit 8.5, Laravel Mix 5, Axios 0.19, Vue 2.6.11.

### Nouveautés clefs
- **Noyau Laravel 7** : adoption du nouveau client HTTP (`Http::get()`), chaînes fluides, casts Eloquent personnalisés et améliorations de la découverte des auteurs de jobs ; dépendances mises à jour (`laravel/framework ^7.0`, `laravel/tinker ^2.0`, `guzzlehttp/guzzle ^6.3`, `fruitcake/laravel-cors ^2.0`).
- **Infrastructure applicative** : middleware CORS (`Fruitcake\Cors`) activé globalement, configuration mail multi-transport (`config/mail.php`), alias `Http` disponible, middleware `password.confirm` ajouté pour les routes sensibles et throttling API conservé.
- **Front-end modernisé** : structure par défaut (`resources/js` & `resources/sass`), Bootstrap 4.4 + Popper, Vue 2.6.11, Laravel Mix 5 et scripts NPM actualisés ; toutes les vues (authentification incluse) sont migrées vers la charte Bootstrap 4.
- **Configuration & environnement** : `.env.example` bascule vers `MAIL_MAILER`, nouveau fichier `config/cors.php`, sessions `same_site = lax`, secure cookie auto et suppression de l'ancien répertoire `resources/assets`.
- **Tests & qualité** : montée vers PHPUnit 8.5, `facade/ignition` pour le debug, configuration SQLite in-memory par défaut ; le bootstrap de tests historique est retiré au profit de l’autoload standard.

### Prérequis
- PHP 7.2.5+ avec les extensions `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`.
- Composer 1.10+
- Node.js 12+ / NPM pour Laravel Mix 5
- MySQL 5.6+ (ou MariaDB équivalent)

### Installation
1. Installer les dépendances PHP :
   ```bash
   composer install
   ```
2. Copier le fichier d’environnement puis générer la clé :
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Renseigner `APP_URL`, les paramètres MySQL (`DB_*`) ainsi que les pilotes cache/queue/broadcast éventuels.
3. (Optionnel) Installer les dépendances front-end et compiler les assets :
   ```bash
   npm install
   npm run dev
   ```
4. Créer la base puis exécuter migrations et jeux d’essai :
   ```bash
   php artisan migrate --seed
   ```
   Sur une base existante, vérifier la présence des colonnes ajoutées depuis Laravel 5.7 (`email_verified_at`, timestamps, etc.).
5. (Si nécessaire) publier le lien symbolique vers `storage` :
   ```bash
   php artisan storage:link
   ```
6. Créer un utilisateur (table `users`) pour l’authentification HTTP Basic des routes `api/*` :
   ```bash
   php artisan tinker
   >>> App\User::create(['name' => 'admin', 'email' => 'admin@example.test', 'password' => Hash::make('motdepasse')]);
   ```

### Lancement
```bash
php artisan serve
```
Interface web : `http://localhost:8000` (liste des factures) et tableau de bord `/home` protégé par `auth` + `verified`.

### API REST (équivalent `WebApiApp`)
Les routes restent protégées par HTTP Basic (`auth.basic`). Les payloads JSON acceptent toujours les propriétés PascalCase via les API Resources (`JsonResource::withoutWrapping()`).

| Méthode & Route | Description |
| --------------- | ----------- |
| `GET /api/clients` | Liste des clients |
| `GET /api/clients/{identifiant}` | Détails d’un client |
| `POST /api/clients` | Création d’un client |
| `PUT /api/clients/{identifiant}` | Mise à jour d’un client |
| `DELETE /api/clients/{identifiant}` | Suppression d’un client |
| `GET /api/produits` | Liste des produits |
| `GET /api/produits/{reference}` | Détails d’un produit |
| `POST /api/produits` | Création d’un produit |
| `PUT /api/produits/{reference}` | Mise à jour d’un produit |
| `DELETE /api/produits/{reference}` | Suppression d’un produit |
| `GET /api/factures` | Liste complète (client + lignes) |
| `GET /api/factures/{numero}` | Détails d’une facture |
| `POST /api/factures` | Création d’une facture et de ses lignes |
| `PUT /api/factures/{numero}` | Mise à jour complète d’une facture |
| `DELETE /api/factures/{numero}` | Suppression d’une facture |
| `GET /api/factures/{numero}/details` | Lignes d’une facture |
| `GET /api/factures/{numero}/details/{reference}` | Ligne spécifique |
| `POST /api/factures/{numero}/details` | Ajout d’une ligne |
| `PUT /api/factures/{numero}/details/{reference}` | Mise à jour d’une ligne |
| `DELETE /api/factures/{numero}/details/{reference}` | Suppression d’une ligne |

### Structure fonctionnelle
- `routes/*.php` : séparation web/API/console/broadcast avec throttling `60,1`, sessions, CSRF et routes signées.
- `app/Http/Kernel` : middleware globaux (`TrustProxies`, `HandleCors`, `CheckForMaintenanceMode`, `TrimStrings`, `ConvertEmptyStringsToNull`) et alias `password.confirm`, `verified`.
- `app/Http/Resources` : `ClientResource`, `ProduitResource`, `DetailFactureResource`, `FactureResource` préservent le contrat JSON existant.
- `app/User` : implémente `MustVerifyEmail`, cast `email_verified_at`, notifications via `Notifiable`.
- `config/*` : mail multi-transport, CORS, sessions (`same_site`), filesystems/queue/redis alignés Laravel 7.
- `resources/views` : layout Bootstrap 4, formulaires d’authentification modernisés, page d’accueil actualisée.
- `database/seeds` : désactivation temporaire des clés étrangères et seeds centralisés (`Client/Produit/FactureTableSeeder`).
- `tests` : configuration SQLite en mémoire via `phpunit.xml`, classes PSR-4.

### Tests et vérifications
- Lancer PHPUnit :
  ```bash
  ./vendor/bin/phpunit
  ```
- Exemple de vérification cURL :
  ```bash
  curl -u admin:motdepasse http://localhost:8000/api/factures
  ```
- Validation rapide :
  ```bash
  php -l app/Models/Facture.php
  ```

### Notes
- Les totaux de facture sont recalculés après chaque modification (facture ou détail).
- Les contrôleurs acceptent PascalCase ou snake_case via `DtoMapper::normalizePayload`.
- `fruitcake/laravel-cors` gère les en-têtes CORS ; ajustez `config/cors.php` si nécessaire.
- L’alias `Http` permet d’appeler les API externes (client HTTP fluent).
- L’interface conserve l’authentification et la vérification d’e-mail (`MustVerifyEmail`).
