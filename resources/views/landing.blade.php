<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'AbsensiKu') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-sans text-gray-900 antialiased bg-white">

    {{-- Navbar --}}
    <nav x-data="{ open: false, scrolled: false }"
         x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 20 })"
         :class="scrolled ? 'bg-white/90 backdrop-blur-md shadow-sm ring-1 ring-gray-950/5' : 'bg-transparent'"
         class="fixed top-0 inset-x-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Logo --}}
                <a href="/" class="inline-flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-[#003580] flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </div>
                    <span class="text-lg font-semibold text-[#003580]">AbsensiKu</span>
                </a>

                {{-- Desktop Nav --}}
                <div class="hidden md:flex items-center gap-8">
                    <a href="#fitur" class="text-sm font-medium text-gray-600 hover:text-[#003580] transition-colors">Fitur</a>
                    <a href="#statistik" class="text-sm font-medium text-gray-600 hover:text-[#003580] transition-colors">Statistik</a>
                    <a href="#tentang" class="text-sm font-medium text-gray-600 hover:text-[#003580] transition-colors">Tentang</a>
                    <a href="#kontak" class="text-sm font-medium text-gray-600 hover:text-[#003580] transition-colors">Kontak</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-[#0071C2] rounded-md text-sm font-semibold text-white hover:bg-[#005999] transition-colors">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-[#0071C2] rounded-md text-sm font-semibold text-white hover:bg-[#005999] transition-colors">
                            Masuk
                        </a>
                    @endauth
                </div>

                {{-- Mobile Hamburger --}}
                <button @click="open = !open" class="md:hidden p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100">
                    <svg x-show="!open" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg x-show="open" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="md:hidden bg-white border-t border-gray-100 shadow-lg">
            <div class="px-4 py-3 space-y-1">
                <a href="#fitur" @click="open = false" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">Fitur</a>
                <a href="#statistik" @click="open = false" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">Statistik</a>
                <a href="#tentang" @click="open = false" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">Tentang</a>
                <a href="#kontak" @click="open = false" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">Kontak</a>
                <div class="pt-2 border-t border-gray-100">
                    @auth
                        <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-md text-sm font-semibold text-white bg-[#0071C2] text-center">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-sm font-semibold text-white bg-[#0071C2] text-center">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="relative pt-16 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-8 items-center min-h-[80vh] py-16">
                {{-- Left: Content --}}
                <div class="max-w-xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#FFB700]/10 text-[#003580] text-xs font-semibold tracking-wide mb-6">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#FFB700]"></span>
                        Sistem Absensi Modern
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 tracking-tight leading-[1.1]">
                        Kelola Karyawan
                        <span class="text-[#003580]"> Lebih Mudah</span>
                    </h1>

                    <p class="mt-6 text-lg text-gray-600 leading-relaxed max-w-lg">
                        Pantau kehadiran, kelola departemen, dan dapatkan laporan kehadiran secara real-time dalam satu platform terintegrasi.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-6 py-3 bg-[#0071C2] rounded-lg text-sm font-semibold text-white hover:bg-[#005999] transition-all duration-200 hover:shadow-lg hover:shadow-[#0071C2]/25">
                                Masuk Dashboard
                                <svg class="ml-2 w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-3 bg-[#0071C2] rounded-lg text-sm font-semibold text-white hover:bg-[#005999] transition-all duration-200 hover:shadow-lg hover:shadow-[#0071C2]/25">
                                Masuk Sekarang
                                <svg class="ml-2 w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                            </a>
                        @endauth
                        <a href="#fitur" class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>

                {{-- Right: Visual --}}
                <div class="relative hidden lg:block">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl ring-1 ring-gray-900/5">
                        <img src="https://picsum.photos/seed/absensi-office/800/600" alt="Tim bekerja di kantor" class="w-full h-auto object-cover" loading="eager">
                        <div class="absolute inset-0 bg-gradient-to-tr from-[#003580]/20 to-transparent"></div>
                    </div>
                    {{-- Floating stat card --}}
                    <div class="absolute -bottom-6 -left-6 bg-white rounded-xl shadow-lg ring-1 ring-gray-900/5 p-4 flex items-center gap-3 transition-transform duration-300 hover:scale-105">
                        <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Kehadiran Hari Ini</p>
                            <p class="text-lg font-bold text-gray-900">{{ $stats['today_attendance'] }} Orang</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features Section (Bento Grid) --}}
    <section id="fitur" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-12">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight">Semua yang Anda Butuhkan</h2>
                <p class="mt-3 text-gray-600 text-lg">Fitur lengkap untuk mengelola data karyawan dan memantau kehadiran tim Anda.</p>
            </div>

            {{-- Bento Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Large feature --}}
                <div class="md:col-span-2 md:row-span-2 bg-white rounded-2xl p-8 ring-1 ring-gray-900/5 hover:shadow-lg transition-shadow duration-300">
                    <div class="w-12 h-12 rounded-xl bg-[#003580]/10 flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-[#003580]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900">Manajemen Karyawan</h3>
                    <p class="mt-2 text-gray-600 leading-relaxed">Kelola data karyawan secara lengkap mulai dari informasi pribadi, departemen, jabatan, hingga foto profil. Semua data tersimpan aman dan mudah diakses.</p>
                    <div class="mt-6 grid grid-cols-2 gap-3">
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                            Data lengkap & terstruktur
                        </div>
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                            Upload foto profil
                        </div>
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                            Pencarian & filter
                        </div>
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                            Validasi data
                        </div>
                    </div>
                </div>

                {{-- Stat card: Dept --}}
                <div class="bg-[#003580] rounded-2xl p-6 text-white">
                    <div class="w-10 h-10 rounded-lg bg-white/20 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                    </div>
                    <p class="text-2xl font-bold">{{ $stats['total_departments'] }}</p>
                    <p class="text-sm text-white/70 mt-1">Departemen</p>
                </div>

                {{-- Stat card: Employees --}}
                <div class="bg-[#0071C2] rounded-2xl p-6 text-white">
                    <div class="w-10 h-10 rounded-lg bg-white/20 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                    </div>
                    <p class="text-2xl font-bold">{{ $stats['total_employees'] }}</p>
                    <p class="text-sm text-white/70 mt-1">Total Karyawan</p>
                </div>

                {{-- Feature: Absensi --}}
                <div class="bg-white rounded-2xl p-6 ring-1 ring-gray-900/5 hover:shadow-lg transition-shadow duration-300">
                    <div class="w-10 h-10 rounded-xl bg-[#FFB700]/15 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-[#003580]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Absensi Harian</h3>
                    <p class="mt-1 text-sm text-gray-600">Check-in dan check-out otomatis dengan deteksi keterlambatan.</p>
                </div>

                {{-- Feature: Laporan --}}
                <div class="bg-white rounded-2xl p-6 ring-1 ring-gray-900/5 hover:shadow-lg transition-shadow duration-300">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Laporan Kehadiran</h3>
                    <p class="mt-1 text-sm text-gray-600">Export CSV, cetak laporan, dan filter data sesuai kebutuhan.</p>
                </div>

                {{-- Feature: Dashboard --}}
                <div class="bg-white rounded-2xl p-6 ring-1 ring-gray-900/5 hover:shadow-lg transition-shadow duration-300">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5M9 11.25v1.5M12 9v3.75m3-6v6" /></svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Dashboard Statistik</h3>
                    <p class="mt-1 text-sm text-gray-600">Ringkasan data dan grafik kehadiran mingguan secara real-time.</p>
                </div>

                {{-- Feature: Jabatan --}}
                <div class="bg-white rounded-2xl p-6 ring-1 ring-gray-900/5 hover:shadow-lg transition-shadow duration-300">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Manajemen Jabatan</h3>
                    <p class="mt-1 text-sm text-gray-600">Atur struktur organisasi dan hierarki jabatan perusahaan.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Statistics Section --}}
    <section id="statistik" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight">Data Real-Time</h2>
                <p class="mt-3 text-gray-600 text-lg">Statistik terkini yang terus diperbarui sesuai aktivitas karyawan.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                {{-- Stat: Total Karyawan --}}
                <div class="relative group bg-gray-50 rounded-2xl p-8 text-center ring-1 ring-gray-900/5 hover:ring-[#003580]/20 transition-all duration-300">
                    <div class="absolute inset-0 rounded-2xl bg-gradient-to-b from-[#003580]/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative">
                        <div class="w-14 h-14 rounded-2xl bg-[#003580]/10 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-7 h-7 text-[#003580]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                        </div>
                        <p class="text-4xl font-bold text-gray-900 tracking-tight">{{ $stats['total_employees'] }}</p>
                        <p class="mt-2 text-sm font-medium text-gray-500">Total Karyawan</p>
                    </div>
                </div>

                {{-- Stat: Total Departemen --}}
                <div class="relative group bg-gray-50 rounded-2xl p-8 text-center ring-1 ring-gray-900/5 hover:ring-[#0071C2]/20 transition-all duration-300">
                    <div class="absolute inset-0 rounded-2xl bg-gradient-to-b from-[#0071C2]/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative">
                        <div class="w-14 h-14 rounded-2xl bg-[#0071C2]/10 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-7 h-7 text-[#0071C2]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                        </div>
                        <p class="text-4xl font-bold text-gray-900 tracking-tight">{{ $stats['total_departments'] }}</p>
                        <p class="mt-2 text-sm font-medium text-gray-500">Total Departemen</p>
                    </div>
                </div>

                {{-- Stat: Kehadiran Hari Ini --}}
                <div class="relative group bg-gray-50 rounded-2xl p-8 text-center ring-1 ring-gray-900/5 hover:ring-emerald-500/20 transition-all duration-300">
                    <div class="absolute inset-0 rounded-2xl bg-gradient-to-b from-emerald-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-50 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-7 h-7 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        </div>
                        <p class="text-4xl font-bold text-gray-900 tracking-tight">{{ $stats['today_attendance'] }}</p>
                        <p class="mt-2 text-sm font-medium text-gray-500">Kehadiran Hari Ini</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- About Section --}}
    <section id="tentang" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight">Tentang AbsensiKu</h2>
                    <p class="mt-4 text-gray-600 leading-relaxed">
                        AbsensiKu adalah sistem manajemen absensi yang dirancang untuk membantu perusahaan mengelola kehadiran karyawan secara efisien. Dengan antarmuka yang intuitif dan data real-time, pengelolaan HR menjadi lebih mudah.
                    </p>
                    <ul class="mt-6 space-y-3">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-[#0071C2] mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                            <span class="text-gray-600">Mudah digunakan tanpa pelatihan khusus</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-[#0071C2] mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                            <span class="text-gray-600">Laporan kehadiran LENGKAP dalam satu klik</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-[#0071C2] mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                            <span class="text-gray-600">Dapat dikembangkan menjadi sistem HRIS</span>
                        </li>
                    </ul>
                </div>
                <div class="relative">
                    <img src="https://picsum.photos/seed/absensi-about/600/400" alt="Tim HR menggunakan AbsensiKu" class="rounded-2xl shadow-lg ring-1 ring-gray-900/5 w-full object-cover" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-20 bg-[#003580]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">Siap Memulai?</h2>
            <p class="mt-4 text-lg text-white/70 max-w-xl mx-auto">Mulai kelola absensi karyawan Anda dengan lebih efisien hari ini juga.</p>
            <div class="mt-8">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-8 py-3.5 bg-[#FFB700] rounded-lg text-sm font-bold text-[#1A1A1A] hover:bg-[#FFB700]/90 transition-all duration-200 hover:shadow-lg hover:shadow-[#FFB700]/25">
                        Masuk Dashboard
                        <svg class="ml-2 w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center px-8 py-3.5 bg-[#FFB700] rounded-lg text-sm font-bold text-[#1A1A1A] hover:bg-[#FFB700]/90 transition-all duration-200 hover:shadow-lg hover:shadow-[#FFB700]/25">
                        Masuk Dashboard
                        <svg class="ml-2 w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                    </a>
                @endauth
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer id="kontak" class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Brand --}}
                <div>
                    <a href="/" class="inline-flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-[#0071C2] flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                            </svg>
                        </div>
                        <span class="text-lg font-semibold">AbsensiKu</span>
                    </a>
                    <p class="mt-4 text-sm text-gray-400 leading-relaxed">Sistem manajemen absensi karyawan modern dan terintegrasi.</p>
                </div>

                {{-- Links --}}
                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider">Tautan</h3>
                    <ul class="mt-4 space-y-2">
                        <li><a href="#fitur" class="text-sm text-gray-400 hover:text-white transition-colors">Fitur</a></li>
                        <li><a href="#statistik" class="text-sm text-gray-400 hover:text-white transition-colors">Statistik</a></li>
                        <li><a href="#tentang" class="text-sm text-gray-400 hover:text-white transition-colors">Tentang</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider">Kontak</h3>
                    <ul class="mt-4 space-y-2">
                        <li class="flex items-center gap-2 text-sm text-gray-400">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                            info@absensiku.id
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-400">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                            Jakarta, Indonesia
                        </li>
                    </ul>
                    {{-- Social placeholders --}}
                    <div class="mt-4 flex gap-3">
                        <a href="#" class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-gray-700 hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" /></svg>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-lg bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-gray-700 hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z" /></svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-gray-800 text-center">
                <p class="text-xs text-gray-500">&copy; {{ date('Y') }} AbsensiKu. Seluruh hak dilindungi.</p>
            </div>
        </div>
    </footer>

</body>
</html>
