# My Collection Dex - Backend Laravel

Backoffice e API per la web app di gestione collezione videogiochi.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
```

Configura il file `.env` con i dati del tuo database MySQL, poi:

```bash
php artisan migrate
# OPPURE importa il file ../database/my_collection_dex.sql in phpMyAdmin
```

Per il backoffice (con asset Bootstrap):
```bash
npm install
npm run dev
```

Avvia il server:
```bash
php artisan serve
```

Il backend gira su `http://localhost:8000`.

## Routes

### Web (Backoffice — richiede login)
- `/` — home pubblica
- `/login`, `/register` — auth
- `/admin` — dashboard
- `/admin/games` — CRUD giochi
- `/admin/consoles` — CRUD console
- `/admin/brands` — CRUD brand
- `/admin/editions` — CRUD edizioni
- `/profile` — profilo utente

### API (per il frontend React)
- `GET /api/games` — lista (filtri: `brand_id`, `console_id`, `edition_id`)
- `GET /api/games/{id}` — dettaglio
- `GET /api/filters` — brand/console/edizioni disponibili

## Upload foto

Le foto vengono salvate in `storage/app/public/games/` tramite `Storage::put()`.
Richiede `php artisan storage:link` per servirle dal path `public/storage/games/`.

## Entità e relazioni

- `Brand` (1) → (N) `Console` (1) → (N) `Game`
- `Edition` (1) → (N) `Game`
