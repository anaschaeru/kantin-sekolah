<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::create('products', function (Blueprint $table) {
      $table->id();

      // Relasi ke tabel categories (Wajib ditulis sebelum kolom lain agar rapi)
      $table->foreignId('category_id')->constrained('categories')->onDelete('restrict');

      $table->string('name');
      $table->decimal('price', 12, 2); // 12 digit total, 2 digit di belakang koma
      $table->integer('stock')->default(0);
      $table->string('image')->nullable();
      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('products');
  }
};
