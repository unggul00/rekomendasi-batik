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
        Schema::create('batiks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_batik');
            $table->text('deskripsi');
            $table->integer('harga');
            $table->string('gambar')->nullable(); // Menyimpan nama file foto batik
            
            /** 
             * FITUR UNTUK ALGORITMA REKOMENDASI (Content-Based Filtering)
             * Kolom-kolom di bawah ini akan digunakan untuk menghitung kemiripan (similarity)
             * antara satu baju batik dengan baju batik lainnya.
             */
            $table->string('motif');    // Contoh: Parang, Megamendung, Kawung, Sekar Jagad
            $table->string('bahan');    // Contoh: Katun, Sutra, Rayon, Prima
            $table->string('warna');    // Contoh: Cokelat, Biru, Merah, Hitam
            $table->string('kategori'); // Contoh: Pria, Wanita, Anak-anak
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batiks');
    }
};