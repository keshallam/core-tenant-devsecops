<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('tenants', function (Blueprint $table) {

            $table->id();

            $table->string('photo')->nullable();

            $table->string('tenant_name');

            $table->string('institution');

            $table->string('pic_name');

            $table->string('pic_phone');

            $table->enum('pks_status',['Sudah','Belum']);

            $table->string('pks_number')->nullable();

            $table->date('contract_start')->nullable();

            $table->date('contract_end')->nullable();

            $table->text('notes')->nullable();

            $table->enum('status',[
                'Aktif',
                'Expired',
                'Recycle'
            ])->default('Aktif');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
