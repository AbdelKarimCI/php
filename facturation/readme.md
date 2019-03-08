## Facturation Laravel 5.8

Application Laravel 5.8 (compatible PHP >= 7.3.0) reproduisant les projets .NET `WebApiApp` (API REST securisee) et `WebFormsApp` (consultation des factures) sur MySQL. Cette montee de version s'appuie sur les composants : framework 5.8.*, PHP 7.3.x, Laravel Mix 4.0, Axios 0.18.1, Vue 2.6.10.

### Nouveautes clefs
- Journalisation centralisee (`LOG_CHANNEL=stack`) via le nouveau fichier `config/logging.php`, avec support Slack / Papertrail et niveaux par environnement (`LOG_LEVEL`).
- Confirmation de mot de passe (`ConfirmPasswordController`, vue `auth/passwords/confirm.blade.php`) et routes automatiques pour les actions sensibles.
- Configuration Redis et cache mise a jour (`Str::slug` pour les prefix, client phpredis/sij) + fichiers `database.php`, `filesystems.php`, `queue.php`, `session.php` aligns sur Laravel 5.8 (support des URL DATABASE_URL, same_site des cookies, liens `storage:link`).
- Ajout du package `beyondcode/laravel-dump-server` et de `laravel-mix` 4.x avec dependances (sass, resolve-url-loader) pour un build front.
- Variables d'environnement modernisees (`LOG_CHANNEL`, `AWS_ACCESS_KEY_ID`, `PUSHER_APP_*`, etc.) et support des notifications mailers/services actualises (`config/services.php`).

### Prerequis
- PHP 7.3.x avec `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`.
- Composer 1.x
- Node.js 10+ / NPM (Laravel Mix 4.x)
- MySQL 5.6+ (ou MariaDB compatible)

### Installation
1. Installer les dependances PHP :
   ```bash
   composer install
   ```
2. Copier le fichier d'environnement puis definir vos parametres :
   ```bash
   cp .env.example .env
   ```
   Mettre a jour `APP_KEY` (`php artisan key:generate`), `APP_URL`, la configuration MySQL (`DB_*`) et, si besoin, les pilotes cache/queue/broadcast.
3. (Optionnel) Installer les dependances front-end et compiler les assets :
   ```bash
   npm install
   npm run dev
   ```
4. Creer la base puis executer migrations et jeux d'essai :
   ```bash
   php artisan migrate --seed
   ```
   Pour une base existante, lancer les migrations afin d'ajouter la colonne `email_verified_at` et les eventuelles mises a jour de schema.
6. (Si vous servez des fichiers publics) creer le lien symbolique storage :
   ```bash
   php artisan storage:link
   ```
5. Creer un utilisateur (table `users`) pour l'authentification HTTP Basic des routes `api/*` :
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
Les routes restent protegees par HTTP Basic (`auth.basic`). Les payloads JSON acceptent toujours les proprietes PascalCase grace aux API Resources (`JsonResource::withoutWrapping()`).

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
- `routes/web.php`, `routes/api.php`, `routes/console.php`, `routes/channels.php` : decoupage web/API/console/broadcast (sessions, CSRF, throttling 60 req/min, commandes Artisan).
- `app/Http/Resources` : `ClientResource`, `ProduitResource`, `DetailFactureResource`, `FactureResource` garantissent la compatibilite JSON historique.
- `app/Providers/RouteServiceProvider` : constante `HOME`, enregistrement des routes signees/verifiees.
- `app/Http/Kernel` : alias `signed`/`verified`, middleware globaux (`TrustProxies`, `TrimStrings`, `ConvertEmptyStringsToNull`).
- `app/User` : implemente `MustVerifyEmail`, cast `email_verified_at` et notifications via `Notifiable`.
- `resources/views` : layout principal modernise (`@guest`, `@csrf`) + vues `auth/verify.blade.php` et `auth/passwords/confirm.blade.php`.
- `config/*` : logging, cache/session, filesystems, services et database rafraichis pour Laravel 5.8.
- `database/migrations` : schema InnoDB + migration pour la colonne `email_verified_at` et compatibilite MySQL 5.7+ (utf8mb4).

### Tests et verifications
- Lancer PHPUnit (version 7.5) :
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
- Composer definie la plateforme PHP 7.3 afin d'assurer la coherence de l'environnement.
- Les reverse-proxy (Heroku, Nginx, load balancers) sont geres via `TrustProxies` 4.x.
- Si l'e-mail n'est pas verifie, l'acces a `/home` est bloque jusqu'a validation ; l'API REST HTTP Basic reste disponible pour compatibilite.
- `LOG_CHANNEL` et `LOG_LEVEL` controlent les sorties Monolog (Stack, Slack, Papertrail) et `phpunit.xml` force le canal `stack` en mode test.
