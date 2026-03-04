<?php

namespace App\Models;

use App\Models\TransactionDetail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
  use HasFactory;

  // 1. Kolom apa saja yang boleh diisi lewat form (Mass Assignment)
  protected $fillable = [
    'category_id', // <-- Wajib menggunakan category_id, bukan category lagi
    'name',
    'price',
    'stock',
    'image',
  ];

    // =========================================================
    // 2. RELASI DATABASE (Jembatan antar tabel)
    // =========================================================

  /**
   * Relasi ke tabel Categories (1 Produk memiliki 1 Kategori)
   * Ini yang membuat kita bisa memanggil: $product->category->name
   */
  public function category()
  {
    return $this->belongsTo(Category::class);
  }

  /**
   * Relasi ke tabel TransactionDetails (1 Produk bisa ada di banyak Transaksi)
   * Ini disiapkan untuk fitur Kasir nanti.
   */
  public function details()
  {
    return $this->hasMany(TransactionDetail::class);
  }
}
