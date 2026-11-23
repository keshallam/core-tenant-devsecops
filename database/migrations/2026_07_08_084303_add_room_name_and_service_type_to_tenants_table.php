<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {

            $table->string('room_name')
                  ->nullable()
                  ->after('institution');

            $table->enum('service_type', [
                'Colocation',
                'VPS'
            ])
            ->nullable()
            ->after('room_name');

        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {

            $table->dropColumn('service_type');
            $table->dropColumn('room_name');

        });
    }
};