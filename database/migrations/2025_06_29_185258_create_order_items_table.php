<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderItemsTable extends Migration
{
    /**
     * Jalankan migrasi: Membuat tabel order_items.
     */
    public function up()
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel orders
            $table->foreignId('order_id')->constrained()->onDelete('cascade');

            // Relasi ke tabel motors
            $table->foreignId('motor_id')->constrained()->onDelete('cascade');

            // Informasi item pesanan
            $table->integer('quantity')->default(1); // jumlah unit motor
            $table->integer('harga');                // harga per unit saat dibeli

            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations: Drop tabel order_items.
     */
    public function down()
    {
        Schema::dropIfExists('order_items');
    }
}
