## Facturation Laravel 6.0 LTS

Application Laravel 6.0 (LTS, sortie 2019-09-03) reproduisant les projets .NET `WebApiApp` (API REST securisee) et `WebFormsApp` (consultation des factures) sur MySQL. Cette iteration exploite les composants disponibles : framework 6.0.x, PHP >= 7.2, PHPUnit 8.x, Laravel Mix 4.0, Axios 0.19, Vue 2.6.10.

### Nouveautes clefs
- **Coeur Laravel 6.0** : bascule sur le cycle SemVer LTS, mise a jour des dependances (`laravel/framework ^6.0`, `nunomaduro/collision ^3.0`, `phpunit/phpunit ^8.0`), suppression de `beyondcode/laravel-dump-server` et adoption des meta-donnees `extra.laravel`.
- **Infrastructure HTTP** : nouveau middleware `App\Http\Middleware\CheckForMaintenanceMode`, `Kernel` reordonne (alias `cache.headers`, priorite `AuthenticateSession`), `.htaccess` modernise (Authorization header) et scripts front (NPM) enrichis (`watch-poll`, build silencieux).
- **Configuration & environnement** : fichiers `config` (`asset_url`, DynamoDB pour le cache, session `same_site`, mail avec canal de log, suppression de `config/compile.php`), `.env.example` ajuste (`smtp.mailtrap.io`, `MAIL_LOG_CHANNEL`).
- **Tests & factories** : `database/factories/UserFactory.php` restitue, seeders en appels classes, bootstrap PHPUnit dedie (`tests/bootstrap.php`) et base de tests PSR-4 (namespace `Tests`, PHP 7.2 type hints).
- **Maintenance & proxies** : `VerifyCsrfToken` publie automatiquement le cookie XSRF, `CheckForMaintenanceMode` et `TrustProxies` assures la compatibilite reverse-proxy.

### Prerequis
- PHP 7.2.x ou 7.3.x avec `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`.
- Composer 1.9+
- Node.js 10+ / NPM (Laravel Mix 4.x)
- MySQL 5.6+ (ou MariaDB equivalent)

### Installation
1. Installer les dependances PHP :
   ```bash
   composer install
   ```
2. Copier le fichier d'environnement et definir vos parametres :
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Renseigner `APP_URL`, la configuration MySQL (`DB_*`) ainsi que les pilotes cache/queue/broadcast si necessaire.
3. (Optionnel) Installer les dependances front-end et compiler les assets :
   ```bash
   npm install
   npm run dev
   ```
4. Creer la base puis executer migrations et jeux d'essai :
   ```bash
   php artisan migrate --seed
   ```
   Sur une base existante, verifier la presence des colonnes ajoutees depuis Laravel 5.7 (`email_verified_at`, timestamps`, etc.).
5. (Si necessaire) publier le lien vers les fichiers publics :
   ```bash
   php artisan storage:link
   ```
6. Creer un utilisateur (table `users`) pour l'authentification HTTP Basic des routes `api/*` :
   ```bash
   php artisan tinker
   >>> App\User::create(['name' => 'admin', 'email' => 'admin@example.test', 'password' => Hash::make('motdepasse')]);
   ```

### Lancement
```bash
php artisan serve
```
Interface web : `http://localhost:8000` (liste des factures) et tableau de bord `/home` protege par `auth` + `verified`.

### API REST (equivalent `WebApiApp`)
Les routes restent protegees par HTTP Basic (`auth.basic`). Les payloads JSON acceptent toujours les proprietes PascalCase via les API Resources (`JsonResource::withoutWrapping()`).

| Methode & Route | Description |
| --------------- | ----------- |
| `GET /api/clients` | Liste des clients |
| `GET /api/clients/{identifiant}` | Details d'un client |
| `POST /api/clients` | Creation d'un client |
| `PUT /api/clients/{identifiant}` | Mise a jour d'un client |
| `DELETE /api/clients/{identifiant}` | Suppression d'un client |
| `GET /api/produits` | Liste des produits |
| `GET /api/produits/{reference}` | Details d'un produit |
| `POST /api/produits` | Creation d'un produit |
| `PUT /api/produits/{reference}` | Mise a jour d'un produit |
| `DELETE /api/produits/{reference}` | Suppression d'un produit |
| `GET /api/factures` | Liste complete (client + lignes) |
| `GET /api/factures/{numero}` | Details d'une facture |
| `POST /api/factures` | Creation d'une facture et de ses lignes |
| `PUT /api/factures/{numero}` | Mise a jour complete d'une facture |
| `DELETE /api/factures/{numero}` | Suppression d'une facture |
| `GET /api/factures/{numero}/details` | Lignes d'une facture |
| `GET /api/factures/{numero}/details/{reference}` | Ligne specifique |
| `POST /api/factures/{numero}/details` | Ajout d'une ligne |
| `PUT /api/factures/{numero}/details/{reference}` | Mise a jour d'une ligne |
| `DELETE /api/factures/{numero}/details/{reference}` | Suppression d'une ligne |

### Structure fonctionnelle
- `routes/*.php` : separation web/API/console/broadcast avec throttling `60,1`, sessions, CSRF et routes signees.
- `app/Http/Kernel` : middleware globaux (`TrustProxies`, `CheckForMaintenanceMode`, `TrimStrings`, `ConvertEmptyStringsToNull`) et alias `cache.headers`, `verified`.
- `app/Http/Resources` : `ClientResource`, `ProduitResource`, `DetailFactureResource`, `FactureResource` preservent le contrat JSON existant.
- `app/User` : implemente `MustVerifyEmail`, cast `email_verified_at`, notifications via `Notifiable`.
- `config/*` : fichiers remis a plat (cache DynamoDB optionnel, session `same_site`, mail `log_channel`, services Mailgun/Postmark/SES).
- `database/seeds` : desactivation temporaire des clefs et appels classes (`Client/Produit/FactureTableSeeder`), factories centralisees.
- `tests` : bootstrap dedie pour accelerer PHPUnit 8 (`config:cache`, `event:cache`) et classes PSR-4.

### Tests et verifications
- Lancer PHPUnit (version 8.x) :
  ```bash
  ./vendor/bin/phpunit
  ```
- Exemple de verification cURL :
  ```bash
  curl -u admin:motdepasse http://localhost:8000/api/factures
  ```
- Validation rapide :
  ```bash
  php -l app/Models/Facture.php
  ```

### Notes
- Les totaux de facture sont recalcules apres chaque modification (facture ou detail).
- Les controleurs acceptent PascalCase ou snake_case via `DtoMapper::normalizePayload`.
- `composer.json` suit desormais la plateforme native (PHP >= 7.2) et laisse la gestion de version a l'environnement.
- `TrustProxies` (Fideloper 4.x) gere les reverse-proxy (Heroku, Nginx, load balancers).
- Si l'e-mail n'est pas verifie, l'acces a `/home` reste bloque jusqu'a validation ; l'API REST HTTP Basic demeure disponible pour compatibilite.
- Les developpeurs peuvent exploiter les nouveautes Laravel 6 (Collections paresseuses, middleware de jobs, composants Blade anonymes) sans migration supplementaire.
