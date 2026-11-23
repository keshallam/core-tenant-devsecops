<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // UPDATED: kolom lama namanya 'photo', tapi controller & semua
        // view kita pakai 'tenant_photo'. Di-rename pakai raw SQL (bukan
        // Schema::renameColumn) supaya gak perlu install package
        // doctrine/dbal segala.
        if (Schema::hasColumn('tenants', 'photo') && ! Schema::hasColumn('tenants', 'tenant_photo')) {

            DB::statement('ALTER TABLE tenants CHANGE photo tenant_photo VARCHAR(255) NULL');

        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tenants', 'tenant_photo') && ! Schema::hasColumn('tenants', 'photo')) {

            DB::statement('ALTER TABLE tenants CHANGE tenant_photo photo VARCHAR(255) NULL');

        }
    }
};