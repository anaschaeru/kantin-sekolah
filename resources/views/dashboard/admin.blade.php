@extends('layouts.master')

@section('title', 'Dashboard Admin')

@section('content')
  <div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">👋 Selamat Datang, Admin!</h1>
    <p class="text-gray-500">Berikut adalah ringkasan aktivitas kantin hari ini.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
      <div class="bg-blue-100 p-4 rounded-xl text-blue-600">
        <i class="fa-solid fa-box-open text-2xl"></i>
      </div>
      <div>
        <p class="text-gray-500 text-sm">Total Produk</p>
        <h3 class="text-2xl font-bold text-gray-800">120</h3>
      </div>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
      <div class="bg-green-100 p-4 rounded-xl text-green-600">
        <i class="fa-solid fa-money-bill-wave text-2xl"></i>
      </div>
      <div>
        <p class="text-gray-500 text-sm">Pendapatan Hari Ini</p>
        <h3 class="text-2xl font-bold text-gray-800">Rp 1.5jt</h3>
      </div>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
      <div class="bg-purple-100 p-4 rounded-xl text-purple-600">
        <i class="fa-solid fa-users text-2xl"></i>
      </div>
      <div>
        <p class="text-gray-500 text-sm">Siswa Jajan</p>
        <h3 class="text-2xl font-bold text-gray-800">45</h3>
      </div>
    </div>
  </div>

  <h2 class="text-lg font-bold text-gray-800 mb-4">Menu Kelola</h2>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <a href="{{ route('products.index') }}"
      class="group block bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-all hover:-translate-y-1">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div
            class="bg-orange-50 p-3 rounded-lg text-orange-500 group-hover:bg-orange-500 group-hover:text-white transition">
            <i class="fa-solid fa-utensils"></i>
          </div>
          <div>
            <h3 class="font-bold text-gray-800">Kelola Makanan</h3>
            <p class="text-sm text-gray-500">Tambah menu atau update stok</p>
          </div>
        </div>
        <i class="fa-solid fa-chevron-right text-gray-300 group-hover:text-orange-500"></i>
      </div>
    </a>

    <a href="#"
      class="group block bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-all hover:-translate-y-1">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="bg-blue-50 p-3 rounded-lg text-blue-500 group-hover:bg-blue-500 group-hover:text-white transition">
            <i class="fa-solid fa-file-invoice"></i>
          </div>
          <div>
            <h3 class="font-bold text-gray-800">Laporan Penjualan</h3>
            <p class="text-sm text-gray-500">Download rekap harian/bulanan</p>
          </div>
        </div>
        <i class="fa-solid fa-chevron-right text-gray-300 group-hover:text-blue-500"></i>
      </div>
    </a>
  </div>
@endsection
