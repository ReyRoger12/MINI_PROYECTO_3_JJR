# Miniproyecto 3 JJR

Requiere PHP 8.3 o superior, Composer y la extensión PDO de SQLite.

## Instalación local

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Abre http://127.0.0.1:8000.
