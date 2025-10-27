# Suite PHP (Laravel)

Ce dépôt héberge l’implémentation PHP/Laravel de la suite de facturation. On y trouve l’API (`facturation/`), les ressources front-end et des scripts d’automatisation.

## Prérequis

- PHP 8.4+
- Composer 2.x
- Node.js 18+ et npm
- Base de données compatible (SQLite par défaut)

## Installation rapide

```bash
cp facturation/.env.example facturation/.env
composer install
php artisan key:generate
npm install
npm run build
php artisan migrate --seed
php artisan serve
```

## Historique

Les notes de version sont disponibles dans `history.fr.md`, `history.en.md` et `history.ar.md`.
