<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
  use HasFactory;

  protected $fillable = [
    'user_id',       // Siswa yang beli
    'cashier_id',    // Petugas kasir
    'total_price',
    'status',
  ];

  /**
   * Relasi ke User (Siswa/Pembeli)
   */
  public function user()
  {
    return $this->belongsTo(User::class, 'user_id');
  }

  /**
   * Relasi ke User (Kasir)
   */
  public function cashier()
  {
    return $this->belongsTo(User::class, 'cashier_id');
  }

  /**
   * Relasi ke Detail (1 Transaksi punya banyak barang belanjaan)
   */
  public function details()
  {
    return $this->hasMany(TransactionDetail::class);
  }
}
