# CCS Solutions

Source snapshot of the ccssolutions.lk production project.

## Project structure

- ccs-admin-app: Laravel dashboard application.
- public_html: Public website and deployed admin entry files.
- docs/database-schema.sql: SQLite database structure only.

## Dashboard source

- app/Http/Controllers: Backend controllers.
- app/Models: Database models.
- resources/views: Blade UI and dashboard screens.
- routes: Application routes.
- config/database.php: Database connection configuration.
- database/migrations: Database migrations.
- public: Dashboard assets.

## Local development

Requirements: PHP 8.4, Composer and SQLite.

1. Enter ccs-admin-app.
2. Run composer install.
3. Copy .env.example to .env.
4. Create database/database.sqlite.
5. Set DB_DATABASE to its absolute local path.
6. Create required storage and bootstrap/cache directories.
7. Run php artisan key:generate.
8. Run php artisan migrate.
9. Run php artisan serve.

Use only local test data and development credentials.
The schema export is a reference for the production database.
Do not import it over a database created by migrations.

Website entry points may require local path and URL adjustments.
Inspect the website PHP files and Laravel routes before running.

## Security

Production database records, API credentials, OAuth tokens,
uploads and server secrets are not intended for this repository.

Do not connect development copies to the production database.
Do not enable real customer notification sending during development.

Create feature branches for changes and submit pull requests.
