<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
  public function index()
  {
    $categories = Category::withCount('products')->latest()->get(); // Ambil semua kategori beserta jumlah produk di dalamnya
    return view('admin.categories.index', compact('categories'));
  }

  public function store(Request $request)
  {
    $request->validate([
      'name' => 'required|unique:categories,name|max:255'
    ]);

    Category::create([
      'name' => $request->name,
      'slug' => Str::slug($request->name) // Mengubah "Makanan Berat" jadi "makanan-berat"
    ]);

    return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!');
  }

  public function update(Request $request, Category $category)
  {
    $request->validate([
      'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
    ]);

    $category->update([
      'name' => $request->name,
      'slug' => Str::slug($request->name),
    ]);

    return redirect()->back()->with('success', 'Kategori berhasil diperbarui!');
  }

  public function destroy(Category $category)
  {
    // Cek apakah kategori masih dipakai oleh produk
    if ($category->products()->count() > 0) {
      return redirect()->back()->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh produk!');
    }

    $category->delete();
    return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
  }
}
