<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Siswa - Peminjaman Proyektor')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 dark:bg-gray-900">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700">
            <div class="p-4">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white">ProyektorApp</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ auth()->user()?->name }}</p>
            </div>
            <nav class="mt-4">
                <a href="{{ route('siswa.dashboard') }}" class="block py-2 px-4 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('siswa.dashboard') ? 'bg-gray-200 dark:bg-gray-700' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('siswa.loans.create') }}" class="block py-2 px-4 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('siswa.loans.create') ? 'bg-gray-200 dark:bg-gray-700' : '' }}">
                    Pinjam Proyektor
                </a>
                <a href="{{ route('siswa.loans.index') }}" class="block py-2 px-4 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('siswa.loans.index') ? 'bg-gray-200 dark:bg-gray-700' : '' }}">
                    Peminjaman Aktif
                </a>
                <a href="{{ route('siswa.history') }}" class="block py-2 px-4 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('siswa.history') ? 'bg-gray-200 dark:bg-gray-700' : '' }}">
                    Riwayat
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 overflow-auto">
            <header class="bg-white dark:bg-gray-800 shadow p-4 flex justify-between items-center">
                <h1 class="text-xl font-semibold text-gray-800 dark:text-white">@yield('header-title', 'Dashboard Siswa')</h1>
                <div class="relative">
                    <button id="userMenuButton" class="flex items-center text-sm rounded-full focus:outline-none">
                        <span class="mr-2 text-gray-700 dark:text-gray-300">{{ auth()->user()?->name }}</span>
                        <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center">
                            <span class="text-gray-600">{{ substr(auth()->user()?->name, 0, 1) }}</span>
                        </div>
                    </button>
                    <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white dark:bg-gray-700 rounded-md shadow-lg py-1 z-50">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">Logout</button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.getElementById('userMenuButton').addEventListener('click', function() {
            document.getElementById('userMenu').classList.toggle('hidden');
        });
        window.addEventListener('click', function(e) {
            if (!document.getElementById('userMenuButton').contains(e.target)) {
                document.getElementById('userMenu').classList.add('hidden');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>