<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return view('welcome');
});

Route::get('/dashboard', function () {
  $role = Auth::user()->role; // Cek role user yang sedang login

  if ($role == 'admin') {
    return view('dashboard.admin'); // Arahkan ke view admin
  }

  if ($role == 'kasir') {
    return view('dashboard.kasir'); // Arahkan ke view kasir
  }

  // Default untuk siswa
  return view('dashboard.siswa');
})->middleware(['auth', 'verified'])->name('dashboard');

// KUNCI GANDA: Harus 'auth' (Login) DAN 'role:admin' (Hanya Admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
  // Semua route di dalam sini sekarang AMAN, hanya admin yang bisa akses
  Route::resource('products', ProductController::class);
  Route::resource('categories', CategoryController::class);
});

Route::middleware('auth')->group(function () {
  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
