<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom deleted_at dibutuhkan model Tenant (SoftDeletes / Recycle Bin),
     * tetapi belum pernah dibuat oleh migration sebelumnya.
     * Dicek dulu supaya aman untuk basis data Laragon yang kolomnya sudah ada.
     */
    public function up(): void
    {
        if (Schema::hasColumn('tenants', 'deleted_at')) {
            return;
        }

        Schema::table('tenants', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('tenants', 'deleted_at')) {
            Schema::table('tenants', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};