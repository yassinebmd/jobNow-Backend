# Job Backoffice (Laravel 12)

Ein modernes Backoffice für die Verwaltung von Jobs, Bewerbungen und administrativen Prozessen. Dieses Projekt ist Teil eines Multi-Repository-Setups und nutzt ein geteiltes Paket `job-shared` über Composer (Path-Repository).

## Features
- Benutzer-Authentifizierung (Laravel Sanctum, Breeze für Scaffolding)
- Rollen-/Rechte-Ready (erweiterbar via Policies/Gates)
- Job- und Bewerbungsverwaltung (Domäne in App-Schichten organisiert)
- Vite + Tailwind CSS + Alpine.js für ein schlankes Frontend
- Queue- und Background-Jobs vorbereitet

## Anforderungen
- PHP ^8.2
- Node.js (empfohlen >= 18)
- Composer
- SQLite (Standard, out-of-the-box) oder eine andere von Laravel unterstützte Datenbank

## Schnellstart

```bash
# 1) Repository klonen
# (dieses Verzeichnis ist das Backoffice: job-backoffice)

# 2) Abhängigkeiten installieren
composer install
npm install

# 3) Umgebungsdatei anlegen und App-Key generieren
copy .env.example .env   # Windows PowerShell: copy .env.example .env
php artisan key:generate

# 4) Datenbank vorbereiten (SQLite als Default)
# Falls nicht vorhanden, erstellt das Skript die DB-Datei automatisch
php artisan migrate --graceful

# 5) Entwicklung starten (Backend + Frontend + Queue + Logs in einem)
composer run dev
# oder separat:
# php artisan serve
# php artisan queue:listen --tries=1
# npm run dev
```

> Hinweis: Das `composer.json` bindet das lokale Paket `job-shared` über ein Path-Repository (`"url": "../job-shared"`). Stelle sicher, dass der Ordner `job-shared` parallel zu `job-backoffice` liegt.

## Konfiguration
- Vite-Eingänge: `resources/css/app.css`, `resources/js/app.js` (siehe `vite.config.js`)
- Tailwind: Purge/Content-Pfade für Blade-Views sind vorkonfiguriert (`tailwind.config.js`)
- Auth: Laravel Breeze/Sanctum vorbereitet (siehe `composer.json` devDependencies)
- Queues: Standard Laravel Queue konfigurierbar über `.env`

## Scripts
- `composer run dev`: Startet Server, Queue-Listener, Laravel Pail (Logs) und Vite parallel.
- `npm run dev`: Startet den Vite-Dev-Server.
- `npm run build`: Production-Build via Vite.

## Testing
- Test-Setup über Pest/Laravel vorhanden (`pestphp/pest`, `pestphp/pest-plugin-laravel`).

```bash
# PHPUnit/Pest ausführen
php artisan test
# oder
./vendor/bin/pest
```

## Deployment
- Abhängigkeiten installieren: `composer install --no-dev --optimize-autoloader`
- Frontend bauen: `npm ci && npm run build`
- App optimieren:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
- Migrationen & Queue:
```bash
php artisan migrate --force
php artisan queue:work --daemon
```

## Ordnerstruktur (Auszug)
- `app/` Domänenlogik, HTTP, Console, Models
- `resources/` Blade-Templates, CSS/JS (Vite)
- `routes/` Routen-Definitionen
- `database/` Migrationen, Seeds, Factories
- `public/` öffentliche Assets, Entry Point

## Lokales Paket: job-shared
Das Paket `job-shared` liefert gemeinsam genutzte Logik (z. B. DTOs, Services, Contracts). Es ist in `composer.json` als Path-Repository registriert und als `job/shared` erfordert. 

Falls du an `job-shared` änderst, führe im Backoffice ggf. `composer dump-autoload` aus. Bei strukturellen Änderungen am Paket ggf. `composer update job/shared`.

## Lizenz
MIT
