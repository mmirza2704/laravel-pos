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
        //field : id_barang, nama_barang, harga, stok, keterangan
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            //membuat field => $table->tipedata('fields', length: 00);
            $table->string('kode_barang', length:6)->unique();
            $table->string('nama_barang', length:64);
            $table->integer('harga');
            $table->integer('stok');
            $table->enum('keterangan',['baru', 'lama']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
