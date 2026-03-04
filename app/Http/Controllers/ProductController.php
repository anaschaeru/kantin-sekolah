<?php

namespace App\Http\Controllers;

use App\Models\Category; // WAJIB: Import model Category
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
  // 1. READ: Tampilkan Semua Produk
  public function index()
  {
    // BEST PRACTICE: Gunakan with('category') untuk mencegah N+1 Query Problem
    $products = Product::with('category')->latest()->get();

    return view('admin.products.index', compact('products'));
  }

  // 2. CREATE: Form Tambah Produk
  public function create()
  {
    // Ambil semua data kategori untuk dropdown
    $categories = Category::all();

    return view('admin.products.create', compact('categories'));
  }

  // 3. STORE: Proses Simpan Data Baru
  public function store(Request $request)
  {
    // Validasi menggunakan category_id
    $validatedData = $request->validate([
      'name' => 'required|string|max:255',
      'category_id' => 'required|exists:categories,id', // Harus ada di tabel categories
      'price' => 'required|numeric|min:0',
      'stock' => 'required|numeric|min:0',
      'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Validasi file gambar (Maks 2MB)
    ]);

    // Cek apakah ada file gambar yang diupload
    if ($request->hasFile('image')) {
      // Simpan file ke folder 'storage/app/public/products'
      $path = $request->file('image')->store('products', 'public');
      $validatedData['image'] = $path;
    }

    Product::create($validatedData);

    return redirect()->route('products.index')->with('success', 'Menu baru berhasil ditambahkan!');
  }

  // 4. SHOW: Tampilkan Detail 1 Produk
  public function show(Product $product)
  {
    return view('admin.products.show', compact('product'));
  }

  // 5. EDIT: Form Ubah Data Produk
  public function edit(Product $product)
  {
    // Ambil data produk yang dipilih DAN semua kategori untuk dropdown
    $categories = Category::all();

    return view('admin.products.edit', compact('product', 'categories'));
  }

  // 6. UPDATE: Proses Simpan Perubahan Data
  public function update(Request $request, Product $product)
  {
    // Validasi menggunakan category_id
    $validatedData = $request->validate([
      'name' => 'required|string|max:255',
      'category_id' => 'required|exists:categories,id', // Harus ada di tabel categories
      'price' => 'required|numeric|min:0',
      'stock' => 'required|numeric|min:0',
      'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // Jika user mengunggah gambar baru
    if ($request->hasFile('image')) {
      // 1. Hapus gambar lama (jika ada) agar hardisk tidak penuh
      if ($product->image) {
        Storage::disk('public')->delete($product->image);
      }
      // 2. Simpan gambar baru
      $path = $request->file('image')->store('products', 'public');
      $validatedData['image'] = $path;
    }

    $product->update($validatedData);

    return redirect()->route('products.index')->with('success', 'Data menu berhasil diperbarui!');
  }

  // 7. DESTROY: Hapus Data
  public function destroy(Product $product)
  {
    // Hapus file gambar fisik dari hardisk sebelum data dihapus dari database
    if ($product->image) {
      Storage::disk('public')->delete($product->image);
    }

    $product->delete();

    return redirect()->route('products.index')->with('success', 'Menu berhasil dihapus dari sistem!');
  }
}
