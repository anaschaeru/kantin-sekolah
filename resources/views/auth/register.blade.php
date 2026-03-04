<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun - Kantin Digital</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
  </style>
</head>

<body class="bg-gray-50">

  <div class="min-h-screen flex">

    <div class="hidden lg:block w-1/2 relative bg-gray-900">
      <img
        src="https://images.unsplash.com/photo-1498837167922-ddd27525d352?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80"
        alt="Healthy Food" class="absolute inset-0 w-full h-full object-cover opacity-50">

      <div class="absolute inset-0 flex flex-col justify-center px-12 text-white z-10">
        <div class="mb-6">
          <h2 class="text-4xl font-bold mb-4 leading-tight">Mulai Hidup Sehat <br>Dari Sekolah.</h2>
          <p class="text-gray-200 text-lg leading-relaxed">
            Bergabunglah dengan Kantin Digital. Pesan makanan favoritmu tanpa antre, bayar cashless, dan nikmati waktu
            istirahatmu.
          </p>
        </div>

        <ul class="space-y-4 mt-4">
          <li class="flex items-center gap-3">
            <div class="bg-green-500 rounded-full p-1"><i class="fa-solid fa-check text-xs"></i></div>
            <span class="font-medium">Pendaftaran Cepat</span>
          </li>
          <li class="flex items-center gap-3">
            <div class="bg-green-500 rounded-full p-1"><i class="fa-solid fa-check text-xs"></i></div>
            <span class="font-medium">Transaksi Aman</span>
          </li>
          <li class="flex items-center gap-3">
            <div class="bg-green-500 rounded-full p-1"><i class="fa-solid fa-check text-xs"></i></div>
            <span class="font-medium">Monitoring Saldo</span>
          </li>
        </ul>
      </div>
    </div>

    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-white overflow-y-auto h-screen">
      <div class="w-full max-w-md space-y-6">

        <div class="text-center">
          <a href="/" class="inline-flex items-center gap-2 mb-6 group">
            <div
              class="bg-orange-100 text-orange-500 w-8 h-8 flex items-center justify-center rounded-lg group-hover:bg-orange-500 group-hover:text-white transition">
              <i class="fa-solid fa-home"></i>
            </div>
          </a>
          <h2 class="text-3xl font-bold text-gray-900">Buat Akun Baru 🚀</h2>
          <p class="mt-2 text-gray-500">Isi data diri Anda dengan benar.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
          @csrf

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <i class="fa-solid fa-user"></i>
              </div>
              <input type="text" name="name" value="{{ old('name') }}" required autofocus
                class="pl-10 block w-full rounded-xl border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 py-3 transition"
                placeholder="Contoh: Budi Santoso">
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">NISN (Nomor Induk Siswa Nasional)</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <i class="fa-solid fa-id-card"></i>
              </div>
              <input type="text" name="nisn" value="{{ old('nisn') }}" required
                class="pl-10 block w-full rounded-xl border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 py-3 transition"
                placeholder="Nomor NISN Anda">
            </div>
            <p class="text-xs text-gray-500 mt-1">*Kosongkan jika Anda Guru/Staff</p>
            <x-input-error :messages="$errors->get('nisn')" class="mt-1" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email Sekolah</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <i class="fa-solid fa-envelope"></i>
              </div>
              <input type="email" name="email" value="{{ old('email') }}" required
                class="pl-10 block w-full rounded-xl border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 py-3 transition"
                placeholder="nama@sekolah.sch.id">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                  <i class="fa-solid fa-lock"></i>
                </div>
                <input type="password" name="password" required
                  class="pl-10 block w-full rounded-xl border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 py-3 transition"
                  placeholder="••••••••">
              </div>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Ulangi Password</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                  <i class="fa-solid fa-lock"></i>
                </div>
                <input type="password" name="password_confirmation" required
                  class="pl-10 block w-full rounded-xl border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 py-3 transition"
                  placeholder="••••••••">
              </div>
            </div>
          </div>
          <x-input-error :messages="$errors->get('password')" class="mt-1" />

          <button type="submit"
            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-gray-900 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition transform hover:-translate-y-0.5 mt-4">
            Daftar Sekarang
          </button>

          <div class="text-center mt-4">
            <p class="text-sm text-gray-600">
              Sudah punya akun?
              <a href="{{ route('login') }}" class="font-bold text-orange-500 hover:text-orange-600 hover:underline">
                Login disini
              </a>
            </p>
          </div>
        </form>
        <div class="mt-8 border-t border-gray-100 pt-6 text-center text-xs text-gray-400">
          &copy; {{ date('Y') }} Kantin Digital Sekolah. Aman & Terpercaya.
        </div>

      </div>
    </div>
  </div>
</body>

</html>
