## Facturation Laravel 8.0

Application Laravel 8.0 (sortie 2020-09-08) qui reproduit les projets .NET `WebApiApp` (API REST securisee) et `WebFormsApp` (consultation de factures) sur MySQL. Cette iteration exploite PHP >= 7.3, Laravel Mix 5, Vue 2.6.12 et les nouveautes du framework (HTTP client fluent, rate limiting personnalise, maintenance avec secret, job batching).

### Nouveautes clefs
- **Noyau Laravel 8** : dependances mises a jour (`laravel/framework ^8.0`, `laravel/ui ^3.0`, `laravel/tinker ^2.0`, `guzzlehttp/guzzle ^7.0`, `fruitcake/laravel-cors ^2.0`). Les routes emploient la syntaxe `[Controller::class, 'methode']`, `RouteServiceProvider` active `RateLimiter::for('api', ...)` et la pagination Bootstrap 4 via `Paginator::useBootstrap()`.
- **Maintenance et operations** : nouveaux middleware `TrustHosts` et `PreventRequestsDuringMaintenance`, support du secret de maintenance (`php artisan down --secret=mon-secret`) et compatibilite avec les commandes de job batching (`Bus::batch()` disponible pour regrouper notifications ou traitements).
- **Infrastructure applicative** : mail multi-transport avec failover (SMTP -> log), HTTP client fluent (`Http::`), `QUEUE_FAILED_DRIVER=database` dans `.env.example`, factories PSR-4 sous `Database\Factories` et seeders classes sous `Database\Seeders`.
- **Front-end modernise** : Laravel Mix 5, Bootstrap 4.5.2, Vue 2.6.12, Axios 0.21, Sass 1.26, watcher `npm run watch` et serveur a chaud `npm run hot`.
- **Qualite et debug** : PHPUnit 9.3, Collision 5 pour les tests, FakerPHP 1.9, middleware `password.confirm` et `verified` conserves, modele utilisateur deplace vers `App\Models\User` avec `HasFactory`.

### Prerequis
- PHP 7.3+ avec les extensions `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`.
- Composer 1.10+
- Node.js 12+ et NPM pour compiler les assets (Laravel Mix 5).
- MySQL 5.6+ (ou MariaDB compatible).

### Installation
1. Installer les dependances PHP :
   ```bash
   composer install
   ```
2. Copier l'environnement et generer la cle :
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Renseigner `APP_URL`, les variables `DB_*`, les pilotes cache/queue et eventuellement le secret de maintenance `APP_MAINTENANCE_SECRET` (utilise avec `php artisan down`).
3. (Optionnel) Installer les dependances front-end et compiler les assets :
   ```bash
   npm install
   npm run dev
   ```
4. Creer la base puis executer migrations et seeds :
   ```bash
   php artisan migrate --seed
   ```
5. (Si necessaire) publier le lien symbolique vers `storage` :
   ```bash
   php artisan storage:link
   ```
6. Creer un compte pour l'authentification HTTP Basic des routes `api/*` :
   ```bash
   php artisan tinker
   >>> App\Models\User::create([
   ...     'name' => 'admin',
   ...     'email' => 'admin@example.test',
   ...     'password' => Hash::make('motdepasse'),
   ... ]);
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
| `GET /api/clients/{identifiant}` | Detail d'un client |
| `POST /api/clients` | Creation d'un client |
| `PUT /api/clients/{identifiant}` | Mise a jour d'un client |
| `DELETE /api/clients/{identifiant}` | Suppression d'un client |
| `GET /api/produits` | Liste des produits |
| `GET /api/produits/{reference}` | Detail d'un produit |
| `POST /api/produits` | Creation d'un produit |
| `PUT /api/produits/{reference}` | Mise a jour d'un produit |
| `DELETE /api/produits/{reference}` | Suppression d'un produit |
| `GET /api/factures` | Liste complete (client + lignes) |
| `GET /api/factures/{numero}` | Detail d'une facture |
| `POST /api/factures` | Creation d'une facture et de ses lignes |
| `PUT /api/factures/{numero}` | Mise a jour complete d'une facture |
| `DELETE /api/factures/{numero}` | Suppression d'une facture |
| `GET /api/factures/{numero}/details` | Lignes d'une facture |
| `GET /api/factures/{numero}/details/{reference}` | Ligne specifique |
| `POST /api/factures/{numero}/details` | Ajout d'une ligne |
| `PUT /api/factures/{numero}/details/{reference}` | Mise a jour d'une ligne |
| `DELETE /api/factures/{numero}/details/{reference}` | Suppression d'une ligne |

### Structure fonctionnelle
- `routes/*.php` : routes web/API/console/broadcast distinctes, syntaxe `Controller::class`, throttle `api` a 60 requetes/minute liee a l'utilisateur ou l'IP.
- `app/Http/Kernel` : middleware globaux (`TrustHosts`, `TrustProxies`, `HandleCors`, `PreventRequestsDuringMaintenance`, `TrimStrings`, `ConvertEmptyStringsToNull`) et alias `password.confirm`, `verified`.
- `app/Models` : modele `User` compatible verification d'email et factories, autres modeles metiers (`Client`, `Produit`, `Facture`) conservent la logique historique.
- `config/mail.php` : transport `failover` (smtp + log) et pige multi-environnements.
- `database/seeders` : seeds regroupes avec suspension reactive des cles et appels classes.
- `tests` : PHPUnit 9, Collision 5, configuration SQLite en memoire via `phpunit.xml`.

### Maintenance et jobs
- Activer un secret de maintenance :
  ```bash
  php artisan down --secret="portfolio-secret"
  ```
  Les deployments peuvent ensuite tester via `https://app.test/portfolio-secret`.
- Les batchs de jobs sont disponibles :
  ```php
  Bus::batch([new RecalculFactures, new EnvoyerSynthese])->onQueue('long')->allowFailures();
  ```
  Utiliser les callbacks `->then()` / `->catch()` pour declencher des notifications.

### Tests et verifications
- Lancer PHPUnit :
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
- Les controlleurs acceptent encore PascalCase ou snake_case via `DtoMapper::normalizePayload`.
- `fruitcake/laravel-cors` gere les en-tetes CORS ; adaptez `config/cors.php` selon vos domaines.
- L'alias `Http` (client fluent) simplifie les integratons externes (`Http::retry()->timeout()`).
- Pensez a executer `npm run prod` avant packaging afin de tirer parti de la compilation Mix 5.
