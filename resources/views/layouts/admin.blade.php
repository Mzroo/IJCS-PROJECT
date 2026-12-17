<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Dashboard - IJCS' }}</title>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-100 font-sans text-gray-800 antialiased" x-data="{ sidebarOpen: false, sidebarCollapsed: false }">

    <div class="min-h-screen flex flex-col md:flex-row">

        <!-- Overlay Mobile saat Sidebar Buka -->
        <div 
            x-show="sidebarOpen" 
            x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="sidebarOpen = false" 
            class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm md:hidden"
            x-cloak
        ></div>

        <!-- SIDEBAR INCLUDED -->
        @include('components.admin.slidebar')

        <!-- KONTEN UTAMA & HEADER -->
        <div class="flex-1 flex flex-col min-w-0">
            
            <!-- TOPBAR / HEADER INCLUDED -->
            @include('components.admin.header')

            <!-- MAIN CONTENT CONTAINER -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-y-auto">
                @yield('content')
            </main>

            <!-- FOOTER ADMIN -->
            <footer class="bg-white border-t border-gray-200 px-6 py-4 text-center text-xs text-gray-500">
                &copy; {{ date('Y') }} Indra Jaya Computer Service (IJCS). All rights reserved.
            </footer>
        </div>

    </div>
@if (session('login_success'))
    <div
        x-data="{
            show: true,
            verified: false,
            init() {
                setTimeout(() => { this.verified = true; }, 650);
                setTimeout(() => { this.show = false; }, 3800);
            }
        }"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2 sm:translate-x-4 sm:translate-y-0"
        x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0 translate-x-4"
        class="fixed top-4 right-4 z-50 w-[calc(100vw-2rem)] max-w-sm bg-white/95 backdrop-blur-xs border border-[#C6D4E6] rounded-2xl shadow-[0_14px_30px_-10px_rgba(27,79,191,0.28)] p-3.5 flex items-center gap-3.5"
        role="status"
        aria-live="polite"
    >
        <!-- IKON KIRI: MUTER DULU -> BERUBAH CENTANG -->
        <div class="relative w-10 h-10 shrink-0 rounded-xl bg-[#F4F7FC] border border-[#E4ECF7] flex items-center justify-center">
            <!-- Spinner Muter (0.65 detik pertama) -->
            <div
                x-show="!verified"
                class="w-5 h-5 rounded-full border-2 border-blue-200 border-t-[#1B4FBF] animate-spin"
            ></div>

            <!-- Centang Sukses (muncul setelah muter) -->
            <div
                x-show="verified"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-50"
                x-transition:enter-end="opacity-100 scale-100"
                class="w-7 h-7 rounded-lg bg-emerald-500 text-white flex items-center justify-center text-xs shadow-xs"
                style="display: none;"
            >
                <i class="fa-solid fa-check"></i>
            </div>
        </div>

        <!-- TEKS STATUS -->
        <div class="flex-1 min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#1B4FBF]" x-text="verified ? 'Sesi Aktif' : 'Memuat Sesi...'"></p>
            <p class="text-xs sm:text-[13px] font-semibold text-[#102033] truncate mt-0.5">
                {{ session('login_success') }}
            </p>
        </div>

        <!-- TOMBOL TUTUP CEPAT -->
        <button
            type="button"
            @click="show = false"
            class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors shrink-0 cursor-pointer"
            aria-label="Tutup notifikasi"
        >
            <i class="fa-solid fa-xmark text-xs"></i>
        </button>
    </div>
@endif
</body>
</html>