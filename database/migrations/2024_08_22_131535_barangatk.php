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
        Schema::create('barangatk', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('kategori_brg_atk');
            $table->string('kode_brg_atk');
            $table->string('nama_brg');
            $table->string('stok_brg');
            $table->string('gambar_brg');
            $table->timestamps();

            $table->foreign('kategori_brg_atk')->references('kategori_brg')->on('kategoribarang')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('kode_brg_atk')->references('kode_brg')->on('kodebarang')->onDelete('cascade')->onUpdate('cascade');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangatk');
    }
};
