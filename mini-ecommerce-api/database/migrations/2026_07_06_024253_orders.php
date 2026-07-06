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
        Schema::create('orders',function (Blueprint $table){
            $table->id('ID');
            $table->string('ORDER_CODE',50);
            $table->unsignedBigInteger('USER_ID');
            $table->unsignedBigInteger('STORE_ID');
            $table->enum('PAYMENT_METHOD',['COD','TF']);
            $table->unsignedBigInteger('TOTAL_PRICE');
            $table->enum('STATUS',['PENDING','DIKEMAS','DIKIRIM','DIBATALKAN','SELESAI']);
            $table->text('SHIPPING_ADDRESS');
            $table->text('NOTES');
            
            $table->timestamp('CREATED_AT')->nullable();
            $table->timestamp('UPDATED_AT')->nullable();

            $table->foreign('USER_ID')->references('ID')->on('users');
            $table->foreign('STORE_ID')->references('ID')->on('store');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
    }
};
