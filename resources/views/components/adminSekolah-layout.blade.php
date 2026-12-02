<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard Admin Sekolah' }} - {{ config('app.name', 'LMS') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen flex bg-[#f4f7fb] font-sans antialiased text-gray-800">

    <!-- Sidebar Kiri Admin Sekolah -->
    <aside class="w-64 bg-[#0f2952] text-white flex flex-col justify-between shrink-0">
        <div>
            <!-- Identitas Sekolah -->
            <div class="px-6 py-5 border-b border-white/10">
                <h1 class="text-base font-bold leading-tight">Sistem Informasi</h1>
                <p class="text-xs text-blue-200 mt-0.5">{{ auth()->user()->school->name ?? 'Nama Sekolah' }}</p>
            </div>

            <!-- Menu Navigasi Admin Sekolah -->
            <nav class="px-3 py-4 space-y-1 text-sm">
                <a href="{{ route('admin-sekolah.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin-sekolah.dashboard') ? 'bg-[#1d437a] text-white font-medium' : 'text-blue-100 hover:bg-[#1d437a]/60' }}">
                    <svg class="w-4 h-4 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>

                <div x-data="{ openPengguna: true }">
                    <button type="button" @click="openPengguna = !openPengguna"
                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin-sekolah.users*') ? 'bg-[#1d437a] text-white font-medium' : 'text-blue-100 hover:bg-[#1d437a]/60' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <span>Pengguna</span>
                        </div>
                        <svg class="w-3.5 h-3.5 text-blue-300 transition-transform" :class="openPengguna ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="openPengguna" class="mt-1 ml-5 space-y-1 border-l border-white/15 pl-3 text-xs">
                        <a href="{{ route('admin-sekolah.users', ['tab' => 'guru']) }}"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin-sekolah.users') && request('tab', 'guru') === 'guru' ? 'bg-white/15 text-white font-medium' : 'text-blue-200 hover:text-white hover:bg-[#1d437a]/60' }}">
                            <svg class="w-3.5 h-3.5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>Guru</span>
                        </a>

                        <a href="{{ route('admin-sekolah.users', ['tab' => 'siswa']) }}"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition {{ request()->routeIs('admin-sekolah.users') && request('tab') === 'siswa' ? 'bg-white/15 text-white font-medium' : 'text-blue-200 hover:text-white hover:bg-[#1d437a]/60' }}">
                            <svg class="w-3.5 h-3.5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Siswa</span>
                        </a>
                    </div>
                </div>

                <a href="{{ route('admin-sekolah.classes') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin-sekolah.classes*') ? 'bg-[#1d437a] text-white font-medium' : 'text-blue-100 hover:bg-[#1d437a]/60' }}">
                    <svg class="w-4 h-4 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    Kelas / Rombel
                </a>

                <a href="{{ route('admin-sekolah.kalender-akademik.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin-sekolah.kalender-akademik*') ? 'bg-[#1d437a] text-white font-medium' : 'text-blue-100 hover:bg-[#1d437a]/60' }}">
                    <svg class="w-4 h-4 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Kalender Akademik
                </a>

                <a href="{{ route('admin-sekolah.progres') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-blue-100 hover:bg-[#1d437a]/60 transition">
                    <svg class="w-4 h-4 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Progres Belajar
                </a>

                <a href="{{ route('admin-sekolah.profile') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin-sekolah.profile') ? 'bg-[#1d437a] text-white font-medium' : 'text-blue-100 hover:bg-[#1d437a]/60' }}">
                    <svg class="w-4 h-4 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Profil
                </a>
            </nav>
        </div>

        <!-- Tombol Logout -->
        <div class="p-4 border-t border-white/10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 text-sm text-blue-100 hover:text-white hover:bg-white/10 rounded-lg transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col">
        <!-- Topbar -->
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $headerTitle ?? 'Dashboard' }}</h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Selamat datang, <span class="font-semibold text-gray-700">{{ auth()->user()->name ?? 'Admin Sekolah' }}</span><br>
                    {{ auth()->user()->school->name ?? '' }}
                </p>
            </div>

            <div class="flex items-center gap-4">
                <button class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </button>
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-[#1d437a] text-white flex items-center justify-center text-xs font-bold">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="text-xs leading-tight">
                        <p class="font-semibold text-gray-800">{{ auth()->user()->name ?? 'Admin Sekolah' }}</p>
                        <p class="text-gray-400">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Slot Konten Halaman -->
        <main class="p-8">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>
</html>
