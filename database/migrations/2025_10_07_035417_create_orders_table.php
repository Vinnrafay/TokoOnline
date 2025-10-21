<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('produk_id')->constrained()->onDelete('cascade');
            $table->string('nama_pemesan');
            $table->integer('jumlah');
            $table->string('alamat');
            $table->string('catatan')->nullable();
            $table->enum('kurir', ['JNE', 'JNT', 'POS']);
            $table->enum('metode_pembayaran', ['Transfer', 'E-Wallet', 'COD']);
            $table->enum('status', ['pending', 'diproses', 'dikirim', 'selesai', 'ditolak'])->default('pending');
            $table->decimal('total_harga' )->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};