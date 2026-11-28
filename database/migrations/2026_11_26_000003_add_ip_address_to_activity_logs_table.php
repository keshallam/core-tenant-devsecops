<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| F8 (DevSecOps): catat alamat IP pada setiap aktivitas agar jejak audit
| bisa dipakai untuk investigasi insiden (mitigasi Repudiation - STRIDE).
*/
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('activity_logs', 'ip_address')) {
            Schema::table('activity_logs', function (Blueprint $table) {
                $table->string('ip_address', 45)->nullable()->after('description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('activity_logs', 'ip_address')) {
            Schema::table('activity_logs', function (Blueprint $table) {
                $table->dropColumn('ip_address');
            });
        }
    }
};
