<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">
<head>
  <meta charset="UTF-8">
  <title>Halaman Blog</title>
  @vite('resources/css/app.css')
  <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full">
  <div class="min-h-full">
    <!-- Navbar -->
    <nav class="bg-gray-800" x-data="{ isOpen: false, profileMenuOpen: false }">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
          <!-- Left Section -->
          <div class="flex items-center">
            <div class="shrink-0">
              <img class="h-8 w-8" src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Logo">
            </div>
            <div class="hidden md:block">
              <div class="ml-10 flex items-baseline space-x-4">
                <a href="/" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Home</a>
                <a href="/blog" class="bg-gray-900 text-white px-3 py-2 rounded-md text-sm font-medium">Blog</a>
                <a href="/about" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">About</a>
                <a href="/contact" class="text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">Contact</a>
              </div>
            </div>
          </div>

          <!-- Right Section -->
          <div class="hidden md:flex items-center space-x-4">
            <!-- Notification Icon -->
            <button class="text-gray-400 hover:text-white focus:outline-none">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                   viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 01-6 0v-1m6 0H9" />
              </svg>
            </button>

            <!-- Profile Dropdown -->
            <div class="relative" x-data="{ open: false }">
              <button @click="open = !open" class="flex text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-800 focus:ring-white">
                <img class="h-8 w-8 rounded-full" src="https://i.pravatar.cc/300" alt="User">
              </button>
              <div x-show="open" @click.outside="open = false" x-transition
                class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 z-20">
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Your Profile</a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Settings</a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sign out</a>
              </div>
            </div>
          </div>

          <!-- Mobile Hamburger -->
          <div class="-mr-2 flex md:hidden">
            <button @click="isOpen = !isOpen" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-700 focus:outline-none">
              <svg class="h-6 w-6" x-show="!isOpen" xmlns="http://www.w3.org/2000/svg" fill="none"
                   viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 6h16M4 12h16M4 18h16" />
              </svg>
              <svg class="h-6 w-6" x-show="isOpen" xmlns="http://www.w3.org/2000/svg" fill="none"
                   viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Mobile Menu -->
      <div x-show="isOpen" class="md:hidden" x-transition>
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
          <a href="/" class="text-white block bg-gray-900 rounded-md px-3 py-2 text-base font-medium">Home</a>
          <a href="/blog" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Blog</a>
          <a href="/about" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">About</a>
          <a href="/contact" class="text-gray-300 hover:bg-gray-700 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Contact</a>
        </div>
        <div class="border-t border-gray-700 pt-4 pb-3 px-5">
          <div class="flex items-center">
            <div class="shrink-0">
              <img class="h-10 w-10 rounded-full" src="https://i.pravatar.cc/300" alt="User Mobile">
            </div>
            <div class="ml-3">
              <div class="text-base font-medium text-white">John Doe</div>
              <div class="text-sm font-medium text-gray-400">john@example.com</div>
            </div>
          </div>
          <div class="mt-3 space-y-1">
            <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-gray-700">Your Profile</a>
            <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-gray-700">Settings</a>
            <a href="#" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:text-white hover:bg-gray-700">Sign out</a>
          </div>
        </div>
      </div>
    </nav>

    <!-- Header -->
    <header class="bg-white shadow">
      <div class="mx-auto max-w-7xl py-6 px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">Blog</h1>
      </div>
    </header>

    <!-- Content -->
    <main>
      <div class="mx-auto max-w-7xl py-10 px-4 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-2">
          @foreach ($posts as $post)
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-5 hover:shadow-md transition">
              <h2 class="text-xl font-semibold text-gray-800 mb-2">
                {{ $post->title }}
              </h2>
              <p class="text-sm text-gray-500 mb-3">
                By {{ $post->author }}
              </p>
              <p class="text-gray-700 text-sm line-clamp-4">
                {{ Str::limit($post->body, 120) }}
              </p>
              <a href="#" class="text-indigo-600 text-sm mt-2 inline-block hover:underline">Read more</a>
            </div>
          @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
          {{ $posts->links() }}
        </div>
      </div>
    </main>
  </div>
</body>
</html>
