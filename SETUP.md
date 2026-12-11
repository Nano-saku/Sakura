# Setup (PHP 8.3+, Composer, Node, MySQL)

1. `composer install`
2. `cp .env.example .env` (Windows: `copy`), then `php artisan key:generate`
3. Create a MySQL database named `salon`. In `.env` set `DB_CONNECTION=mysql`, `DB_DATABASE=salon`, `DB_USERNAME`, `DB_PASSWORD`.
4. `php artisan migrate`
5. `php artisan test`

## Where things go (MVC)

- Models: `app/Models`
- Views: `resources/views`
- Controllers: `app/Http/Controllers`
- Routes: `routes/web.php`
- Business logic (availability engine, later): `app/Services`
