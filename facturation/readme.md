## Facturation Laravel 5.7

Application Laravel 5.7 (compatible PHP >= 7.2.0) reproduisant les projets .NET `WebApiApp` (API REST securisee) et `WebFormsApp` (consultation des factures) sur MySQL. Cette montee de version s'aligne sur : framework 5.7.3, PHP 7.2.x, Laravel Mix 2.1.x, Axios 0.18, Vue 2.5.17.

### Nouveautes clefs
- Verification d'adresse e-mail native (`MustVerifyEmail`) avec routes signees et throttling (`VerificationController`, middleware `verified`).
- Alias middleware enrichis (`signed`, `verified`) et `fideloper/proxy` 4.x pour une meilleure prise en charge des reverse-proxy.
- Scripts Composer modernises (`@php artisan package:discover --ansi`) et dependances front alignees sur Laravel Mix 2.1.x.
- Migration ajoutant `email_verified_at` et modele `User` caste en `datetime` pour conserver l'historique des validations.

### Prerequis
- PHP 7.2.x avec `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`.
- Composer 1.x
- Node.js 8/10 + NPM (Laravel Mix 2.1.x)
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
   Pour une base existante, ajoutez la colonne `email_verified_at` via `php artisan migrate`.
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
- `resources/views` : layout principal modernise (`@guest`, `@csrf`) et ecran `auth/verify.blade.php`.
- `database/migrations` : schema InnoDB + migration pour la colonne `email_verified_at`.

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
- Les controleurs acceptent PascalCase ou snake_case via `DtoMapper::normalizePayload`.
- Composer definie la plateforme PHP 7.2.
- Les reverse-proxy (Heroku, Nginx, load balancers) sont geres via `TrustProxies` 4.x.
- Si l'e-mail n'est pas verifie, l'acces a `/home` est bloque jusqu'a validation ; l'API REST HTTP Basic reste disponible pour compatibilite.
