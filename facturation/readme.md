## Facturation Laravel 5.2

Application Laravel 5.2 (compatible PHP >= 7.0.0) reproduisant les fonctionnalites des projets .NET `WebApiApp` (API REST securisee) et `WebFormsApp` (consultation des factures) en s'appuyant sur MySQL.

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
3. (Optionnel) Ajuster les autres variables (.env) selon votre environnement (cache, queue, diffusion temps reel, mail, AWS, Redis, etc.) :
   - `BROADCAST_DRIVER` (`null`, `log`, `redis`, `pusher`…)
   - identifiants `PUSHER_*` / `MEMCACHED_*` si necessaire
   - `FILESYSTEM_*`, `MAIL_*`, `AWS_*`, `MAILGUN_*`, `SES_*`, `STRIPE_SECRET`, etc.
4. Creer la base de donnees MySQL puis executer les migrations et les jeux d'essai :
   ```bash
   php artisan migrate --seed
   ```
5. Creer au moins un utilisateur (table `users`) pour l'authentification HTTP Basic requise par les routes `api/*`.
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
- `app/Models` : entites Eloquent (`Client`, `Produit`, `Facture`, `DetailFacture`)
- `app/Http/Controllers/Api` : controleurs REST avec serialisation compatible DTO .NET (`DtoMapper`)
- `app/Http/Kernel.php` : middleware groups `web`/`api` (CSRF uniquement cote web, throttling 60 req/min sur l'API)
- `resources/views/factures/index.blade.php` : vue Blade equivalente a `Default.aspx`
- `database/migrations` : schema MySQL (clients, produits, factures, lignes)
- `database/seeds/*` : donnees d'exemple (clients, produits, factures)

### Tests et outils
- Verifier la syntaxe :
  ```bash
  php -l app/Models/Client.php
  ```
- Tester un endpoint :
  ```bash
  curl -u admin:motdepasse http://localhost:8000/api/factures
  ```

### Notes
- Les totaux sont recalcules a chaque modification (factures et details).
- Les controleurs acceptent aussi bien les noms de proprietes PascalCase (herites de l'API .NET) que snake_case.
- L'API beneficie du throttling natif Laravel 5.2 (60 requetes/min par defaut via le middleware `api`).
- Les migrations utilisent InnoDB avec cles etrangeres (`ON DELETE CASCADE` pour les details).
