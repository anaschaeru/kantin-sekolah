@extends('layouts.master')

@section('title', 'Kelola Kategori')

@section('content')
  <div class="container mx-auto">
    <div class="flex flex-col md:flex-row gap-6">

      <div class="w-full md:w-1/4">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-6">
          <div class="flex items-center gap-2 mb-4 text-orange-500">
            <i class="fa-solid fa-folder-plus text-xl"></i>
            <h3 class="font-bold text-gray-800 text-lg">Tambah Kategori</h3>
          </div>

          <form action="{{ route('categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
              <input type="text" name="name"
                class="w-full rounded-xl border-gray-200 focus:ring-orange-500 focus:border-orange-500"
                placeholder="Misal: Minuman Segar" required>
              @error('name')
                <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
              @enderror
            </div>
            <button type="submit"
              class="w-full bg-orange-500 text-white py-3 rounded-xl font-bold hover:bg-orange-600 transition shadow-md">
              Simpan Kategori
            </button>
          </form>
        </div>
      </div>

      <div class="w-full md:w-3/4">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
          <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-white">
            <h3 class="font-bold text-gray-800 text-xl text-orange-500">Daftar Kategori</h3>
            <span class="bg-orange-50 text-orange-600 px-3 py-1 rounded-full text-xs font-bold">
              Total: {{ $categories->count() }} Kategori
            </span>
          </div>

          @if (session('success'))
            <div
              class="m-6 p-4 bg-green-50 text-green-700 rounded-xl border-l-4 border-green-500 flex items-center gap-3">
              <i class="fa-solid fa-circle-check"></i>
              <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
          @endif

          <div class="overflow-x-auto">
            <table class="w-full text-left">
              <thead class="bg-gray-50 text-gray-400 text-xs uppercase font-bold tracking-widest">
                <tr>
                  <th class="px-6 py-4">Nama Kategori</th>
                  <th class="px-6 py-4">Slug</th>
                  <th class="px-6 py-4 text-center">Jumlah Produk</th>
                  <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100">
                @forelse($categories as $category)
                  <tr class="hover:bg-gray-50/50 transition">
                    <td class="px-6 py-4">
                      <div class="font-bold text-gray-800">{{ $category->name }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 font-mono">{{ $category->slug }}</td>
                    <td class="px-6 py-4 text-center">
                      <span
                        class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs font-bold border border-blue-100">
                        {{ $category->products_count }} Produk
                      </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                      <div class="flex justify-end gap-2">
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                          onsubmit="return confirm('Apakah Anda yakin? Menghapus kategori dapat mempengaruhi data produk terkait.')">
                          @csrf @method('DELETE')
                          <button type="submit"
                            class="text-red-400 hover:bg-red-50 w-9 h-9 flex items-center justify-center rounded-lg transition"
                            title="Hapus">
                            <i class="fa-solid fa-trash-can"></i>
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="px-6 py-12 text-center">
                      <div class="flex flex-col items-center text-gray-400">
                        <i class="fa-solid fa-folder-open text-4xl mb-2"></i>
                        <p>Belum ada kategori yang ditambahkan.</p>
                      </div>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </div>
@endsection
