<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {

            $table->id();

            // nullable + nullOnDelete: kalau user dihapus, log lama tetap ada
            // (user_id jadi null), tidak ikut hilang.
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // contoh: tenant_created, tenant_updated, tenant_deleted,
            // tenant_restored, user_login
            $table->string('type');

            // snapshot nama tenant SAAT kejadian — sengaja disimpan sebagai
            // string biasa (bukan foreign key ke tenants), supaya log tetap
            // utuh & terbaca walau tenant-nya sudah dihapus permanen nanti.
            $table->string('tenant_name')->nullable();

            $table->string('description')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};