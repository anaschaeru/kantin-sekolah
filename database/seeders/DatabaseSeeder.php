<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // PENTING: Untuk enkripsi password

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    // ==========================================
    // BUAT AKUN
    // ==========================================
    // 1. Buat Akun ADMIN
    User::create([
      'name' => 'Administrator',
      'email' => 'admin@kantin.com',
      'password' => Hash::make('password'), // Passwordnya 'password'
      'role' => 'admin',
      'nisn' => null,     // Admin tidak butuh NISN
      'balance' => 0,
    ]);

    // 2. Buat Akun KASIR
    User::create([
      'name' => 'Petugas Kasir',
      'email' => 'kasir@kantin.com',
      'password' => Hash::make('password'),
      'role' => 'kasir',
      'nisn' => null,
      'balance' => 0,
    ]);

    // 3. Buat Akun SISWA (Budi)
    User::create([
      'name' => 'Budi Santoso',
      'email' => 'siswa1@kantin.com',
      'password' => Hash::make('password'),
      'role' => 'siswa',
      'nisn' => '1234567890', // NISN Unik
      'balance' => 50000,     // Kita kasih saldo awal 50.000 buat tes belanja
    ]);

    // 3. Buat Akun SISWA 2 (Siti) - Biar ada temannya
    User::create([
      'name' => 'Siti Aminah',
      'email' => 'siswa2@kantin.com',
      'password' => Hash::make('password'),
      'role' => 'siswa',
      'nisn' => '0987654321',
      'balance' => 15000,
    ]);

    // ==========================================
    // BUAT DATA KATEGORI (DUMMY)
    // ==========================================
    $categories = [
      ['name' => 'Makanan Berat', 'slug' => 'makanan-berat'],
      ['name' => 'Minuman Dingin', 'slug' => 'minuman-dingin'],
      ['name' => 'Minuman Panas', 'slug' => 'minuman-panas'],
      ['name' => 'Camilan / Snack', 'slug' => 'camilan-snack'],
    ];

    foreach ($categories as $category) {
      Category::create($category);
    }
  }
}
