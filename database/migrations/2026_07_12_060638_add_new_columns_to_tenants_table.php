<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {

            $table->text('alamat')
                ->nullable()
                ->after('pic_phone');

            $table->date('tanggal_pks')
                ->nullable()
                ->after('pks_number');

            $table->bigInteger('nilai_abonemen')
                ->nullable()
                ->after('service_type');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {

            $table->dropColumn([
                'alamat',
                'tanggal_pks',
                'nilai_abonemen'
            ]);

        });
    }
};
