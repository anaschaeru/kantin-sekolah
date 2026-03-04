@extends('layouts.master')

@section('title', 'Edit Produk')

@section('content')
  <div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden p-8">

      <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-orange-500 transition">
          <i class="fa-solid fa-arrow-left text-xl"></i>
        </a>
        <h2 class="text-2xl font-bold text-gray-800">Edit Menu: {{ $product->name }}</h2>
      </div>

      <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data"
        class="space-y-5">
        @csrf
        @method('PUT')

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
          <input type="text" name="name" value="{{ old('name', $product->name) }}"
            class="w-full rounded-xl border-gray-200 focus:ring-orange-500 focus:border-orange-500" required>
          @error('name')
            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
          @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
            <select name="category_id" class="w-full rounded-xl border-gray-200" required>
              <option value="" disabled>-- Pilih Kategori --</option>

              @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                  {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                  {{ $category->name }}
                </option>
              @endforeach

            </select>
            @error('category_id')
              <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
            @enderror
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Update Stok</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
              class="w-full rounded-xl border-gray-200 focus:ring-orange-500 focus:border-orange-500" required>
            @error('stock')
              <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
            @enderror
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual (Rp)</label>
          <input type="number" name="price" value="{{ old('price', (int) $product->price) }}"
            class="w-full rounded-xl border-gray-200 focus:ring-orange-500 focus:border-orange-500" required>
          @error('price')
            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Foto Produk</label>

          @if ($product->image)
            <div class="mb-3">
              <img src="{{ asset('storage/' . $product->image) }}" alt="Preview"
                class="h-24 w-24 object-cover rounded-xl border">
              <span class="text-xs text-gray-500">Gambar saat ini</span>
            </div>
          @endif

          <input type="file" name="image" accept="image/*"
            class="w-full rounded-xl border-gray-200 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
          <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah gambar. (Maksimal 2MB)</p>
          @error('image')
            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
          @enderror
        </div>

        <div class="pt-4">
          <button type="submit"
            class="w-full bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 transition shadow-lg hover:shadow-blue-500/30">
            Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection
