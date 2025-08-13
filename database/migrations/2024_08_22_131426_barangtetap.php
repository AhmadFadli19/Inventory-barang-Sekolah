<?php

use App\Models\kategori;
use App\Models\kategoribarang;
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
        Schema::create('barangtetap', function (Blueprint $table) {
        $table->bigIncrements('id');
        $table->string('kategori_brg_tetap');  // Foreign key yang merujuk ke kategori_brg
        $table->string('kode_brg_tetap');
        $table->string('nama_brg');
        $table->string('stok_brg');
        $table->enum('kondisi_brg', ['BAIK', 'BURUK']);
        $table->string('gambar_brg');
        $table->string('ruangan');
        $table->timestamps();

        // Definisikan foreign key untuk merujuk ke kategori_brg di tabel kategoribarang
        $table->foreign('kategori_brg_tetap')->references('kategori_brg')->on('kategoribarang')->onDelete('cascade')->onUpdate('cascade');
        $table->foreign('kode_brg_tetap')->references('kode_brg')->on('kodebarang')->onDelete('cascade')->onUpdate('cascade');
        $table->foreign('ruangan')->references('ruangan')->on('ruangan')->onDelete('cascade')->onUpdate('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangtetap');
    }
};
