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
       Schema::create('store', function (Blueprint $table) {
            $table->id('ID');
            $table->string('STORE_NAME', 100);
            $table->string('STORE_PHOTO', 255)->default('default_toko.png');
            $table->text('PAYMENT_OPTS'); 
            $table->string('QRIS', 250)->nullable();
            $table->unsignedBigInteger('ID_PENJUAL')->nullable(); // Menghubungkan 1 toko ke 1 akun penjual
            $table->enum('STATUS', ['1', '0'])->default('1');
            // $table->timestamps();
            $table->timestamp('CREATED_AT')->nullable();
            $table->timestamp('UPDATED_AT')->nullable();


            $table->foreign('id_penjual')->references('ID')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store');
    }
};
