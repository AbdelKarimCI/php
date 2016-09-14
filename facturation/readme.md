## Facturation Laravel 5.3

Application Laravel 5.3 (compatible PHP >= 7.0.0) reproduisant les fonctionnalites des projets .NET `WebApiApp` (API REST securisee) et `WebFormsApp` (consultation des factures) en s'appuyant sur MySQL.

### Prerequis
- PHP 7.0.x avec l'extension `openssl`
- Composer
- MySQL 5.6+ (ou MariaDB compatible)

### Installation
1. Installer les dependances :
   ```bash
   composer install
   ```
2. Copier le fichier d'environnement et definir vos parametres :
   ```bash
   cp .env.example .env
   ```
   Mettre a jour au minimum `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, ainsi qu'une cle d'application :
   ```bash
   php artisan key:generate
   ```
3. (Optionnel) Ajuster les autres variables `.env` selon votre environnement (cache, filesystems, queue, diffusion temps reel, notifications, etc.) :
   - `BROADCAST_DRIVER` (`null`, `log`, `redis`, `pusher`...)
   - Identifiants `PUSHER_*`, `MEMCACHED_*`, `MAIL_*`, `AWS_*`, `MAILGUN_*`, `SES_*`, `STRIPE_SECRET`, etc.
4. Creer la base de donnees MySQL puis executer les migrations et jeux d'essai :
   ```bash
   php artisan migrate --seed
   ```
5. Creer au moins un utilisateur (table `users`) pour l'authentification HTTP Basic requise par les routes `api/*` :
   ```bash
   php artisan tinker
   >>> App\User::create(['name' => 'admin', 'email' => 'admin@example.test', 'password' => Hash::make('motdepasse')]);
   ```

### Lancement
```bash
php artisan serve
```
Interface web disponible via `http://localhost:8000` : tableau des factures avec bouton d'actualisation (equivalent `WebFormsApp`).

### API REST (equivalent `WebApiApp`)
Toutes les routes sont protegees par HTTP Basic (`auth.basic`). Les corps JSON acceptent la casse Pascal (`Numero`, `DateEmission`...) comme dans l'API .NET.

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
| `GET /api/factures` | Liste des factures (client + details) |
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
- `routes/web.php`, `routes/api.php`, `routes/console.php`, `routes/channels.php` : decoupage Laravel 5.3 (routes web avec sessions/CSRF, API stateless avec throttling 60 req/min, commandes Artisan declarees par closure, canaux de broadcast).
- `app/Providers/RouteServiceProvider` + `BroadcastServiceProvider` : chargent automatiquement les nouveaux fichiers de routes et l'enregistrement des canaux temps reel.
- `app/Http/Kernel.php` : piles `web`/`api` utilisant les nouveaux middlewares (`ValidatePostSize`, `TrimStrings`, `SubstituteBindings`).
- `app/Http/Controllers/Auth` : controleurs `Login/Register/Forgot/Reset` alignes sur les traits 5.3 (`AuthenticatesUsers`, `RegistersUsers`, `SendsPasswordResetEmails`, `ResetsPasswords`).
- `app/Models` : entites metiers (`Client`, `Produit`, `Facture`, `DetailFacture`) + `App\User` desormais `Notifiable`.
- `app/Services/DtoMapper` : transformation DTO <-> domaine.
- `resources/views/factures/index.blade.php` : vue equivalente a `Default.aspx`.
- `database/migrations` & `database/seeds` : schema MySQL et donnees d'exemple.

### Tests et outils
- Verifier rapidement la syntaxe :
  ```bash
  php -l app/Models/Client.php
  ```
- Tester un endpoint :
  ```bash
  curl -u admin:motdepasse http://localhost:8000/api/factures
  ```

### Notes
- Les totaux de factures sont recalcules a chaque modification (factures et details).
- Les controleurs acceptent indifferemment les proprietes PascalCase (heritees de l'API .NET) ou snake_case.
- Middleware `api` applique le throttling 60 req/min (valeur par defaut Laravel 5.3).
- Les migrations utilisent InnoDB avec cles etrangeres (`ON DELETE CASCADE` pour les details).
- L'infrastructure de notifications/broadcast (Pusher, Redis...) est prete via `Notification` et les canaux declares dans `routes/channels.php`.
