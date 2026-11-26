<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| F1 (DevSecOps): kolom default_password menyimpan password TEKS POLOS dan
| ditampilkan ke admin (data-default-password di halaman Management User).
| Ini Information Disclosure (STRIDE) / OWASP A02 Cryptographic Failures.
|
| Migration ini menghapus kolom tersebut beserta seluruh isinya. Password
| login tetap aman di kolom `password` (hash bcrypt), jadi tidak ada user
| yang kehilangan akses. Admin tetap bisa MERESET password lewat form Edit.
*/
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'default_password')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('default_password');
            });
        }
    }

    public function down(): void
    {
        // Kolom dibuat ulang KOSONG: password teks polos yang sudah dihapus
        // memang tidak boleh (dan tidak bisa) dikembalikan.
        if (! Schema::hasColumn('users', 'default_password')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('default_password')->nullable()->after('password');
            });
        }
    }
};
