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
        Schema::create('orders_details', function (Blueprint $table) {
            $table->id('ID');
            $table->unsignedBigInteger('ORDER_ID');
            $table->unsignedBigInteger('PRODUCT_ID');
            $table->string('PRODUCT_NAME');
            $table->unsignedBigInteger('PRICE');
            $table->integer('QTY');
            $table->unsignedBigInteger('SUBTOTAL');
            
            $table->timestamp('CREATED_AT')->nullable();
            $table->timestamp('UPDATED_AT')->nullable();

            
            // $table->foreign('USER_ID')->references('ID')->on('users');
            $table->foreign('ORDER_ID')->references('ID')->on('orders');
            $table->foreign('PRODUCT_ID')->references('ID')->on('product');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders_details');
    }
};
