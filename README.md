# Sistem Helpdesk - Tim I

Aplikasi helpdesk berbasis Laravel untuk mata kuliah PAW.

## Cara menjalankan
1. Masuk ke folder `helpdesk-laravel`
2. `composer install`
3. Salin `.env.example` jadi `.env`, lalu `php artisan key:generate`
4. Atur database di `.env`, lalu `php artisan migrate`
5. `php artisan serve`