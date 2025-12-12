# PMIS-Laravel

Project Management Information System (PMIS) - scaffolded for Laravel >=12, PHP >=8.3, Filament v4.

This repository contains generated migrations, models, Filament Resources, tests, and docs derived from the provided ER diagram (docs/er-diagram.mmd).

## Quick setup (exact commands)

1. Install PHP 8.3+ and Composer.
2. Create project (or use this repo):
```bash
# from scratch using Composer (recommended)
composer create-project laravel/laravel:^12 pmis-laravel
cd pmis-laravel
# require Filament v4 and other packages
composer require filament/filament:"^4.0" laravel/sanctum
# copy generated files into the project root (or clone this repo)
```

3. Copy generated files from this scaffold (or merge):
```bash
# if you cloned this scaffold, copy into project
rsync -av /path/to/PMIS-Laravel/ ./
```

4. Install node deps, build assets (if using Breeze/Jetstream or Filament frontend)
```bash
npm install
npm run build
```

5. Run migrations and seeders
```bash
php artisan migrate
php artisan db:seed
```

6. Run tests
```bash
php artisan test
```

7. Serve
```bash
php artisan serve --port=8000
```

## Contents
- database/migrations/ : generated migrations
- app/Models/ : Eloquent models
- app/Filament/Resources/ : Filament Resources, Forms, Tables, Widgets
- tests/Feature/ : basic feature tests
- docs/er-diagram.mmd : Mermaid ER diagram (source file)

See docs/ for Mermaid diagrams and further notes.
