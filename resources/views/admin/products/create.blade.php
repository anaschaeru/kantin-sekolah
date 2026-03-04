@extends('layouts.master')

@section('content')
  <div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden p-8">
      <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Menu Baru</h2>

      <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
          <input type="text" name="name" value="{{ old('name') }}" required
            class="w-full rounded-xl border-gray-200 focus:ring-orange-500 focus:border-orange-500"
            placeholder="Misal: Nasi Ayam Geprek">
          @error('name')
            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
          @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
            <select name="category_id" class="w-full rounded-xl border-gray-200" required>
              <option value="" disabled selected>-- Pilih Kategori --</option>

              @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                  {{ $category->name }}
                </option>
              @endforeach

            </select>
            @error('category_id')
              <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
            @enderror
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Stok Awal</label>
            <input type="number" name="stock" value="{{ old('stock') }}" required
              class="w-full rounded-xl border-gray-200">
            @error('stock')
              <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
            @enderror
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual (Rp)</label>
          <input type="number" name="price" value="{{ old('price') }}" required
            class="w-full rounded-xl border-gray-200" placeholder="Contoh: 15000">
          @error('price')
            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Foto Produk (Opsional)</label>
          <input type="file" name="image" accept="image/*"
            class="w-full rounded-xl border-gray-200 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
          @error('image')
            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
          @enderror
        </div>

        <div class="flex gap-3 pt-4">
          <button type="submit"
            class="flex-1 bg-orange-500 text-white font-bold py-3 rounded-xl hover:bg-orange-600 transition">Simpan
            Produk</button>
          <a href="{{ route('products.index') }}"
            class="flex-1 bg-gray-100 text-gray-600 text-center font-bold py-3 rounded-xl hover:bg-gray-200 transition">Batal</a>
        </div>
      </form>
    </div>
  </div>
@endsection
