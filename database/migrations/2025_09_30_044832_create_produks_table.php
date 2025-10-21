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
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->integer('harga')->unsigned();  // Tambah unsigned biar gak negatif
            $table->integer('stok')->unsigned();   // Sama buat stok
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');  // Fix typo: 'nonaktifkan' → 'nonaktif', tambah default
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};