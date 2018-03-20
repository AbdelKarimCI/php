## Facturation Laravel 5.5 LTS

Application Laravel 5.5 LTS (compatible PHP >= 7.2.0) qui reproduit les fonctionnalites des projets .NET `WebApiApp` (API REST securisee) et `WebFormsApp` (consultation des factures) avec MySQL. framework 5.5.39, PHP 7.2.x, Mix 1.x.

### Nouveautes clefs
- API Resources (`app/Http/Resources/*`) pour serialiser les reponses JSON tout en conservant le format historique via `JsonResource::withoutWrapping()`.
- Middleware `TrustProxies` (fideloper/proxy 3.3.*) et ordre de priorite des middleware conforme a Laravel 5.5.
- Exigence PHP 7.2 dans Composer (`config.platform.php = 7.2.0`).
- Scripts Composer modernises (`@php ...`, `package:discover`) sans `artisan optimize`, supprime depuis Laravel 5.5.

### Prerequis
- PHP 7.2.x avec `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`.
- Composer 1.x
- Node.js 8/9 + NPM (Laravel Mix 1.x)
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
   Mettre a jour au minimum `APP_KEY` (`php artisan key:generate`), `APP_URL`, la configuration MySQL (`DB_*`) ainsi que les drivers eventuels (cache, queue, broadcast).
3. (Optionnel) Installer les dependances front-end et compiler les assets :
   ```bash
   npm install
   npm run dev
   ```
4. Creer la base de donnees puis executer migrations et jeux d'essai :
   ```bash
   php artisan migrate --seed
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
Interface web disponible via `http://localhost:8000` : tableau des factures avec actualisation (equivalent `WebFormsApp`).

### API REST (equivalent `WebApiApp`)
Toutes les routes restent protegees par HTTP Basic (`auth.basic`). Les payloads JSON acceptent toujours les proprietes PascalCase (`Numero`, `DateEmission`, ...) grace aux API Resources qui projettent les memes cles qu'historiquement.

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
- `routes/web.php`, `routes/api.php`, `routes/console.php`, `routes/channels.php` : separation web/API/console/broadcast 5.5 (sessions + CSRF cote web, API stateless throttle 60 req/min, closures Artisan).
- `app/Http/Resources` : `ClientResource`, `ProduitResource`, `DetailFactureResource`, `FactureResource` encapsulent la serialisation et simplifient les controleurs.
- `app/Providers/AppServiceProvider` : configuration `Schema::defaultStringLength(191)` (MySQL < 5.7) et `JsonResource::withoutWrapping()` pour conserver le format historique.
- `app/Http/Kernel.php` : middleware globaux modernises (`TrustProxies`, `ValidatePostSize`, `TrimStrings`, `ConvertEmptyStringsToNull`) et priorisation officielle de Laravel 5.5.
- `app/Services/DtoMapper` : conserve les conversions d'entree (normalisation PascalCase/snake_case, parsing `Carbon`) pour assurer la compatibilite ascendante.
- `resources/views` : gabarits Blade pour l'espace public/connexion relies aux routes nommees.
- `resources/assets` + `webpack.mix.js` : Laravel Mix 1.x (webpack 3) pour les assets.
- `database/migrations` & `database/seeds` : schema et donnees de demonstration MySQL/InnoDB (cle etrangere, cascade).

### Tests et verifications
- Lancer les tests PHPUnit (PHP >= 7.2) :
  ```bash
  ./vendor/bin/phpunit
  ```
- Exemple de verification cURL :
  ```bash
  curl -u admin:motdepasse http://localhost:8000/api/factures
  ```
- Validation rapide d'un fichier :
  ```bash
  php -l app/Models/Facture.php
  ```

### Notes
- Les totaux de factures sont recalcules apres chaque modification (facture ou detail).
- Les controleurs acceptent indifferemment PascalCase ou snake_case grace a `DtoMapper::normalizePayload`.
- La configuration Composer pour le runtime en PHP 7.2.
- Les proxies (Heroku, Nginx en frontal, load balancer) sont correctement detectes via `TrustProxies`.
- Les notifications/broadcast restent disponibles via `Notification` et `routes/channels.php`.
