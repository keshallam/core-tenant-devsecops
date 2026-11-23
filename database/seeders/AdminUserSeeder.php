<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/*
|--------------------------------------------------------------------------
| AdminUserSeeder
|--------------------------------------------------------------------------
| Membuat akun Administrator awal.
|
| DevSecOps (T55 / temuan F5): password TIDAK lagi ditulis di kode.
| Nilainya diambil dari variabel lingkungan ADMIN_SEED_PASSWORD
| (lewat config/core.php) sehingga tidak ikut ter-commit ke Git.
|
| Password otomatis di-hash bcrypt oleh cast 'hashed' pada model User.
|--------------------------------------------------------------------------
*/

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('core.admin_seed.password');

        if (! is_string($password) || strlen($password) < 12) {
            throw new RuntimeException(
                'ADMIN_SEED_PASSWORD belum diatur di .env atau kurang dari 12 karakter.'
            );
        }

        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Administrator',
                'email'    => config('core.admin_seed.email'),
                'password' => $password,
                'role'     => 'admin',
            ]
        );
    }
}
