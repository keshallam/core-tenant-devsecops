<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi khusus CORE Tenant
|--------------------------------------------------------------------------
| Nilai dibaca dari .env di sini (bukan langsung lewat env() di seeder),
| karena env() mengembalikan null setelah `php artisan config:cache`.
*/

return [
    'admin_seed' => [
        'email'    => env('ADMIN_SEED_EMAIL', 'admin@core-tenant.test'),
        'password' => env('ADMIN_SEED_PASSWORD'),
    ],
];
