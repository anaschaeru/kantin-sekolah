<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
  //
  use HasFactory;
  // =========================================================
  // 1. Kolom apa saja yang boleh diisi lewat form (Mass Assignment)
  // =========================================================
  protected $fillable = ['name', 'slug']; // Kolom yang bisa diisi massal

  // =========================================================
  // 2. RELASI DATABASE (Jembatan antar tabel)
  // =========================================================
  public function products()
  {
    return $this->hasMany(Product::class);
  }
}
