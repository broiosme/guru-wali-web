<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guru Wali App</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gray-50 font-sans antialiased">
    <div class="flex h-screen">
        <aside class="w-64 bg-white border-r flex flex-col justify-between">
            <div>
                <div class="p-6">
                    <h1 class="text-2xl font-bold text-blue-700">Guru Wali App</h1>
                </div>

                <nav class="mt-2">
                    <x-nav-link href="{{ route('dashboard') }}" :active="request()->is('dashboard')">
                        Dashboard
                    </x-nav-link>
                    <x-nav-link href="{{ route('jurnal.index') }}" :active="request()->is('jurnal*')">
                        Jurnal Pendampingan
                    </x-nav-link>
                    <x-nav-link href="{{ route('siswa.index') }}" :active="request()->is('siswa*')">
                        Daftar Siswa
                    </x-nav-link>
                    <x-nav-link href="{{ route('konsultasi.index') }}" :active="request()->is('konsultasi*')">
                        Konsultasi
                    </x-nav-link>
                    <x-nav-link href="{{ route('kolaborasi.index') }}" :active="request()->is('kolaborasi*')">
                        Kolaborasi Guru
                    </x-nav-link>
                    <x-nav-link href="{{ route('laporan.index') }}" :active="request()->is('laporan*')">
                        Laporan Perkembangan
                    </x-nav-link>
                </nav>
            </div>

            <div class="p-4 border-t">
                <div class="flex items-center space-x-3 mb-4">
                    <div
                        class="w-10 h-10 rounded-full bg-red-600 flex items-center justify-center text-white font-bold">
                        GW
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">Abdi Rahman Afandi</p>
                        <p class="text-xs text-gray-500">Guru Wali</p>
                    </div>
                    <button class="ml-auto text-gray-400 hover:text-gray-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                </div>

                <a href="#" class="flex items-center text-red-500 text-sm font-medium hover:bg-red-50 p-2 rounded">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                    Keluar
                </a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white border-b flex items-center justify-end px-8">
                <button class="text-gray-500 hover:bg-gray-100 p-2 rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z">
                        </path>
                    </svg>
                </button>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>