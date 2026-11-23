<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Kenapa migration baru, bukan edit migration lama?
|--------------------------------------------------------------------------
| Migration "add_email_to_users_table" sudah tercatat SUDAH JALAN di
| tabel `migrations` kamu (makanya kolom email & email_verified_at
| sudah ada). Baris `default_password` yang ada di file itu sekarang
| ditambahkan SETELAH migration itu dieksekusi, jadi `php artisan
| migrate` tidak akan menjalankan ulang file itu dan kolomnya tidak
| pernah benar-benar tercipta.
|
| Migration ini:
| 1. Menambahkan kolom `default_password` (cek dulu biar aman kalau di
|    environment lain kolomnya sudah ada / migration lama sempat jalan
|    lengkap).
| 2. Membenahi akun yang sudah ada: nilai `password` yang masih berupa
|    TEKS POLOS (bukan hash bcrypt) disalin ke `default_password` biar
|    admin bisa lihat di popup Edit User, lalu `password` aslinya
|    di-hash yang benar supaya login tetap berfungsi.
| 3. Akun yang password-nya SUDAH berupa hash bcrypt (diawali $2y$/$2a$/
|    $2b$) tidak diutak-atik — memang tidak mungkin mengambil teks
|    aslinya kembali dari hash.
|--------------------------------------------------------------------------
*/

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'default_password')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('default_password')->nullable()->after('password');
            });
        }

        DB::table('users')->select('id', 'password')->get()->each(function ($user) {

            $looksHashed = str_starts_with($user->password, '$2y$')
                || str_starts_with($user->password, '$2a$')
                || str_starts_with($user->password, '$2b$');

            if ($looksHashed) {
                return;
            }

            DB::table('users')->where('id', $user->id)->update([
                'default_password' => $user->password,
                'password'         => Hash::make($user->password),
            ]);

        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'default_password')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('default_password');
            });
        }
    }
};