@extends('layouts.master')

@section('title', 'Kelola Produk')

@section('content')
  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
      <h3 class="font-bold text-gray-800 text-xl">Persediaan Produk</h3>

      <div class="flex gap-3">
        <a href="{{ route('categories.index') }}"
          class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2 rounded-xl font-bold transition flex items-center gap-2 border border-gray-200">
          <i class="fa-solid fa-tags text-gray-500"></i> Kelola Kategori
        </a>

        <a href="{{ route('products.create') }}"
          class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-xl font-bold transition flex items-center gap-2 shadow-lg shadow-orange-200">
          <i class="fa-solid fa-plus"></i> Tambah Menu
        </a>
      </div>
    </div>

    @if (session('success'))
      <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 m-6 rounded-r-xl flex items-center gap-3">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}
      </div>
    @endif

    <div class="overflow-x-auto">
      <table class="w-full text-left">
        <thead class="bg-gray-50 text-gray-400 text-xs uppercase font-bold tracking-widest">
          <tr>
            <th class="px-6 py-4">Foto</th>
            <th class="px-6 py-4">Nama Produk</th>
            <th class="px-6 py-4">Kategori</th>
            <th class="px-6 py-4">Harga</th>
            <th class="px-6 py-4">Stok</th>
            <th class="px-6 py-4 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @forelse ($products as $product)
            <tr class="hover:bg-gray-50/50 transition">
              <td class="px-6 py-4">
                @if ($product->image)
                  <img src="{{ asset('storage/' . $product->image) }}" alt="Foto Produk"
                    class="h-16 w-16 object-cover rounded-xl border shadow-sm">
                @else
                  <div
                    class="bg-gray-100 border border-dashed border-gray-300 rounded-xl w-16 h-16 flex items-center justify-center">
                    <i class="fa-solid fa-image text-gray-400"></i>
                  </div>
                @endif
              </td>
              <td class="px-6 py-4 font-semibold text-gray-800">{{ $product->name }}</td>

              <td class="px-6 py-4">
                <span
                  class="bg-orange-50 text-orange-600 px-3 py-1 rounded-full text-xs font-medium border border-orange-100">
                  {{ $product->category->name ?? 'Tanpa Kategori' }}
                </span>
              </td>

              <td class="px-6 py-4 font-bold text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
              <td class="px-6 py-4">
                <span
                  class="{{ $product->stock < 10 ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }} px-3 py-1 rounded-full text-xs font-bold">
                  {{ $product->stock }} Pcs
                </span>
              </td>
              <td class="px-6 py-4">
                <div class="flex justify-center gap-2">
                  <a href="{{ route('products.edit', $product->id) }}"
                    class="text-blue-500 hover:bg-blue-50 w-9 h-9 flex items-center justify-center rounded-lg transition border border-transparent hover:border-blue-100"
                    title="Edit">
                    <i class="fa-solid fa-pen-to-square"></i>
                  </a>

                  <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                      class="text-red-500 hover:bg-red-50 w-9 h-9 flex items-center justify-center rounded-lg transition border border-transparent hover:border-red-100"
                      title="Hapus">
                      <i class="fa-solid fa-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-6 py-12 text-center">
                <div class="flex flex-col items-center text-gray-400">
                  <i class="fa-solid fa-box-open text-4xl mb-2"></i>
                  <p>Belum ada produk yang ditambahkan.</p>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
