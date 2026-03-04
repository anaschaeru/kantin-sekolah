<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
  use HasFactory;

  // 1. Kolom yang diizinkan untuk diisi secara massal
  protected $fillable = [
    'transaction_id', // ID dari struk transaksi utamanya
    'product_id',     // Barang apa yang dibeli
    'quantity',       // Jumlah barang yang dibeli
    'subtotal',       // Harga barang x Jumlah
  ];

    // =========================================================
    // 2. RELASI DATABASE
    // =========================================================

  /**
   * Relasi ke tabel Transactions (Induk)
   * Artinya: Rincian belanja ini adalah milik sebuah Struk Transaksi tertentu.
   */
  public function transaction()
  {
    return $this->belongsTo(Transaction::class);
  }

  /**
   * Relasi ke tabel Products
   * Artinya: Rincian belanja ini merujuk ke produk fisik apa di etalase.
   */
  public function product()
  {
    return $this->belongsTo(Product::class);
  }
}
