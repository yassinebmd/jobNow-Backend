# Job Backoffice (Laravel 12)

A modern backoffice system for managing jobs, applications, and admin tasks.
This project is part of a multi-repository setup and uses a shared package called job-shared (linked with Composer as a local path repository).

# 🚀 Features

User authentication (Laravel Sanctum + Breeze)

Role & permission ready (extendable with Policies/Gates)

Job and application management

Clean frontend with Vite + Tailwind CSS + Alpine.js

Ready for queues and background jobs

🧰 Requirements

PHP ^8.2

Node.js (recommended >= 18)

Composer

SQLite (default) or any database supported by Laravel

⚡ Quick Start
# 1) Clone the repository
# (this folder is the backoffice: job-backoffice)

# 2) Install dependencies
composer install
npm install

# 3) Create the .env file and generate app key
copy .env.example .env   # (on Windows PowerShell)
php artisan key:generate

# 4) Run database migrations (SQLite is default)
php artisan migrate --graceful

# 5) Start development (runs backend, frontend, queue & logs)
composer run dev
# or separately:
# php artisan serve
# php artisan queue:listen --tries=1
# npm run dev


Note:
The composer.json links the shared package job-shared using a local path repository ("url": "../job-shared").
Make sure the job-shared folder is placed next to job-backoffice.

⚙️ Configuration

Vite entry points: resources/css/app.css, resources/js/app.js

Tailwind: already configured for all Blade view paths

Auth: set up with Breeze & Sanctum

Queues: configurable in .env

🧩 Scripts

composer run dev → runs Laravel, queue listener, logs, and Vite together

npm run dev → starts Vite dev server

npm run build → builds production assets

🧪 Testing

Uses Pest for testing (pre-configured).

php artisan test
# or
./vendor/bin/pest

🚀 Deployment
# Install dependencies
composer install --no-dev --optimize-autoloader

# Build frontend
npm ci && npm run build

# Optimize app
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations & queue workers
php artisan migrate --force
php artisan queue:work --daemon

📁 Folder Structure

app/ → main logic (controllers, models, etc.)

resources/ → Blade templates, CSS, JS (Vite)

routes/ → route definitions

database/ → migrations, seeds, factories

public/ → assets and entry point

🔗 Shared Package: job-shared

job-shared contains shared logic (e.g., models, DTOs, services, interfaces).
It’s registered as a local Composer package ("job/shared") and linked via ../job-shared.

If you make changes in job-shared, run:

composer dump-autoload


If the structure changes, run:

composer update job/shared

📄 License

MIT
