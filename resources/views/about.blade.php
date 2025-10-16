<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">
<head>
  <meta charset="UTF-8">
  <title>Halaman About</title>
  @vite('resources/css/app.css')
  <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full">
  <div class="min-h-full" x-data="{ isOpen: false, profileOpen: false }">
    <!-- Navbar -->
    <nav class="bg-gray-800">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
          <!-- Kiri: Logo dan Menu -->
          <div class="flex items-center">
            <div class="shrink-0">
              <img class="h-8 w-8" src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Logo">
            </div>
            <div class="hidden md:block">
              <div class="ml-10 flex items-baseline space-x-4">
                <a href="/" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Home</a>
                <a href="/blog" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Blog</a>
                <a href="/about" class="bg-gray-900 text-white px-3 py-2 rounded-md text-sm font-medium">About</a>
                <a href="/contact" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Contact</a>
              </div>
            </div>
          </div>

          <!-- Kanan: Notifikasi & Profil (Desktop) -->
          <div class="hidden md:flex items-center space-x-4">
            <!-- Notifikasi -->
            <button type="button" class="relative bg-gray-800 p-1 text-gray-400 hover:text-white rounded-full focus:outline-none">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022 23.848 23.848 0 0 0 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
              </svg>
            </button>

            <!-- Profil Dropdown Desktop -->
            <div class="relative" x-data="{ open: false }">
              <button @click="open = !open" class="flex items-center rounded-full bg-gray-800 text-sm focus:outline-none">
                <img class="h-8 w-8 rounded-full" src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="User">
              </button>
              <div x-show="open" @click.outside="open = false" x-transition class="absolute right-0 z-10 mt-2 w-48 bg-white rounded-md shadow-lg py-1 ring-1 ring-black/5">
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Your Profile</a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Settings</a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sign out</a>
              </div>
            </div>
          </div>

          <!-- Hamburger Button -->
          <div class="-mr-2 flex md:hidden">
            <button @click="isOpen = !isOpen" type="button" class="inline-flex items-center justify-center rounded-md bg-gray-800 p-2 text-gray-400 hover:text-white hover:bg-gray-700 focus:outline-none">
              <svg class="h-6 w-6" x-show="!isOpen" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
              <svg class="h-6 w-6" x-show="isOpen" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Mobile Menu -->
      <div class="md:hidden" x-show="isOpen" x-transition>
        <div class="space-y-1 px-2 pt-2 pb-3 sm:px-3">
          <a href="/" class="block text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-base font-medium">Home</a>
          <a href="/blog" class="block text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-base font-medium">Blog</a>
          <a href="/about" class="block bg-gray-900 text-white px-3 py-2 rounded-md text-base font-medium">About</a>
          <a href="/contact" class="block text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-base font-medium">Contact</a>
        </div>

        <!-- Mobile Profil -->
        <div class="border-t border-gray-700 pt-4 px-5 pb-3">
          <div class="flex items-center">
            <img class="h-10 w-10 rounded-full" src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
            <div class="ml-3">
              <div class="text-base font-medium text-white">Tom Cook</div>
              <div class="text-sm font-medium text-gray-400">tom@example.com</div>
            </div>
          </div>
          <div class="mt-3 space-y-1">
            <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-400 hover:text-white hover:bg-gray-700">Your Profile</a>
            <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-400 hover:text-white hover:bg-gray-700">Settings</a>
            <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-400 hover:text-white hover:bg-gray-700">Sign out</a>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main -->
    <main>
      <section class="max-w-5xl mx-auto py-16 px-6">
        <h2 class="text-2xl font-semibold text-gray-800 mb-4">Tentang Sistem Informasi Mahasiswa</h2>
        <p class="text-gray-600 leading-relaxed text-lg">
          Sistem Informasi Mahasiswa ini dikembangkan sebagai bagian dari proyek pembelajaran berbasis Laravel,
          dengan tujuan untuk menampilkan data mahasiswa secara terstruktur, informatif, dan terintegrasi.
          Sistem ini terinspirasi dari <strong>PDDIKTI</strong> yang menjadi acuan nasional dalam pengelolaan data pendidikan tinggi di Indonesia.
        </p>
        <p class="text-gray-600 leading-relaxed text-lg mt-4">
          Fitur utama yang tersedia meliputi tampilan daftar mahasiswa, data program studi, serta informasi akademik lainnya
          yang dapat diperbarui dan diakses secara real-time.
          Dengan adanya sistem ini, diharapkan dapat tercipta transparansi dan kemudahan dalam mengelola informasi kampus.
        </p>
        <p class="text-gray-600 leading-relaxed text-lg mt-4">
          Pengembangan proyek ini juga bertujuan untuk memberikan pengalaman praktis dalam membangun sistem informasi berbasis web
          menggunakan <strong>Laravel</strong> dan <strong>Tailwind CSS</strong> sebagai fondasi antarmuka yang modern dan responsif.
        </p>
      </section>
    </main>
  </div>
</body>
</html>
