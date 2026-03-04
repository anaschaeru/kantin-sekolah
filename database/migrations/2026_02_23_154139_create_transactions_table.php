<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    // Tabel Induk: Menyimpan data struk transaksi
    Schema::create('transactions', function (Blueprint $table) {
      $table->id();

      // Relasi ke Siswa (Pembeli)
      $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

      // Relasi ke Kasir (Petugas)
      $table->foreignId('cashier_id')->constrained('users')->onDelete('cascade');

      $table->decimal('total_price', 12, 2);
      $table->enum('status', ['pending', 'success', 'failed'])->default('success');
      $table->timestamps();
    });

    // Tabel Anak (Detail): Menyimpan rincian barang apa saja yang dibeli
    Schema::create('transaction_details', function (Blueprint $table) {
      $table->id();

      // Relasi ke transaksi mana
      $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');

      // Relasi ke produk apa yang dibeli
      $table->foreignId('product_id')->constrained('products')->onDelete('restrict');

      $table->integer('quantity');
      $table->decimal('subtotal', 12, 2); // Harga produk * quantity saat itu
      $table->timestamps();
    });
  }

  public function down(): void
  {
    // Hapus detail dulu, baru hapus induknya (agar tidak error constraint)
    Schema::dropIfExists('transaction_details');
    Schema::dropIfExists('transactions');
  }
};
