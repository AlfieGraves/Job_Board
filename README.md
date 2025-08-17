# Everard Job Board (Laravel 12 + Breeze + Blade)

## Features
- Roles: **Employer** / **Job Seeker**
- Employers: create, edit, delete jobs; view applicants
- Seekers: browse & apply (cover letter + optional PDF)
- Public search/filter by keyword, type, location, tags
- Expiration: expired jobs hidden publicly; visible to owners
- File uploads: PDFs up to 2MB

## Tech
- PHP 8.2+ / Laravel 12.x
- SQLite (for quick setup)
- Laravel Breeze (auth)
- Vite (assets)

## Setup
```bash
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
# Edit .env:
# DB_CONNECTION=sqlite
# DB_DATABASE=/absolute/path/to/database/database.sqlite

composer install
npm install
php artisan migrate
php artisan storage:link
npm run dev
php artisan serve
