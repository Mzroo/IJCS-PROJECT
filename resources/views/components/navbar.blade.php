<header x-data="{ open: false }" class="sticky top-0 z-50 font-sans" style="font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;">
    <!-- 1. TOPBAR INFORMASI -->
    <div class="hidden md:block bg-[#12378A] text-[#DCE6F7] text-xs font-medium border-b border-white/10 py-2">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            
            <!-- SEBELAH KIRI: Alamat & Slogan -->
            <div class="flex items-center space-x-4">
                <span class="flex items-center gap-1.5">
                    <i class="fa-solid fa-location-dot text-[#F7C948]" aria-hidden="true"></i>
                    <span>Tambun Utara, Kab. Bekasi</span>
                </span>
                <span class="text-white/25">|</span>
                <span class="flex items-center gap-1.5">
                    <i class="fa-solid fa-shield-halved text-emerald-300" aria-hidden="true"></i>
                    <span>Garansi Pengerjaan &amp; Check-Up Gratis</span>
                </span>
            </div>

            <!-- SEBELAH KANAN: Jam Operasional -->
            <div class="flex items-center gap-2">
                <span class="font-bold text-white">Buka Hari Ini:</span>
                <span class="text-[#DCE6F7]">Senin - Sabtu (08.00 - 20.00 WIB)</span>
            </div>

        </div>
    </div>

    <!-- 2. NAVBAR UTAMA (SOLID COBALT BLUE #1B4FBF) -->
    <nav class="bg-[#1B4FBF] text-white border-b border-[#143D99] shadow-[0_8px_24px_-12px_rgba(16,32,51,0.45)] transition-colors">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                <!-- BRAND LOGO (RESPONSIVE & TERKUNCI PROPORSINYA) -->
                <a href="{{ route('public.home') }}" class="flex items-center gap-2.5 sm:gap-3 min-w-0 group focus-visible:outline-2 focus-visible:outline-white focus-visible:outline-offset-4 rounded-xl">
                    <!-- Kotak Badge Putih agar kontras dengan navbar biru & tidak melenceng -->
                    <div class="w-10 h-10 sm:w-11 sm:h-11 p-1.5 bg-white rounded-xl flex items-center justify-center shrink-0 shadow-xs overflow-hidden group-hover:scale-105 transition-transform">
                        <img
                            src="{{ asset('assets/img/logo.png') }}"
                            alt="Logo IJCS Indra Jaya Computer"
                            class="w-full h-full object-contain select-none"
                            loading="eager"
                        >
                    </div>

                    <!-- Teks Brand dengan truncate aman di layar HP sangat kecil -->
                    <div class="min-w-0">
                        <span class="text-lg sm:text-xl font-bold tracking-tight block leading-none text-white">IJCS</span>
                        <span class="text-[11px] font-medium text-[#C8DAFA] tracking-tight block mt-0.5 truncate">Indra Jaya Computer</span>
                    </div>
                </a>

                <!-- DESKTOP MENU -->
                <div class="hidden md:flex items-center space-x-7 text-sm font-semibold h-16 shrink-0">
                    <a href="{{ route('public.home') }}#tracking" class="h-full flex items-center text-white/90 hover:text-white border-b-2 border-transparent hover:border-[#F7C948] transition-colors">
                        Cek Status
                    </a>

                    <a href="{{ route('public.home') }}#layanan" class="h-full flex items-center text-white/90 hover:text-white border-b-2 border-transparent hover:border-[#F7C948] transition-colors">
                        Alur &amp; Layanan
                    </a>
                    <a href="{{ route('public.home') }}#produk" class="h-full flex items-center text-white/90 hover:text-white border-b-2 border-transparent hover:border-[#F7C948] transition-colors">
                        Sparepart
                    </a>
            
                    <a href="{{ route('public.home') }}#biaya" class="h-full flex items-center text-white/90 hover:text-white border-b-2 border-transparent hover:border-[#F7C948] transition-colors">
                        Tarif Biaya
                    </a>
                    <a href="{{ route('public.home') }}#lokasi" class="h-full flex items-center text-white/90 hover:text-white border-b-2 border-transparent hover:border-[#F7C948] transition-colors">
                        Lokasi Toko
                    </a>

                    <!-- INDIKATOR JIKA STAF SEDANG LOGIN -->
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 bg-[#F7C948] hover:bg-[#EDBB2F] text-[#102033] text-xs font-bold rounded-xl shadow-xs transition-colors flex items-center gap-1.5">
                            <i class="fa-solid fa-gauge-high text-xs" aria-hidden="true"></i>
                            <span>Dashboard Admin</span>
                        </a>
                    @endauth
                </div>

                <!-- MOBILE HAMBURGER BUTTON -->
                <div class="flex md:hidden items-center shrink-0">
                    <button 
                        @click="open = !open" 
                        type="button" 
                        class="w-10 h-10 rounded-xl bg-white/15 hover:bg-white/25 text-white flex items-center justify-center focus:outline-none transition-colors border border-white/20 cursor-pointer"
                        aria-label="Toggle Navigation Menu"
                        :aria-expanded="open.toString()"
                    >
                        <i class="fa-solid text-lg" :class="open ? 'fa-xmark' : 'fa-bars'" aria-hidden="true"></i>
                    </button>
                </div>

            </div>
        </div>

        <!-- MOBILE DROPDOWN MENU -->
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             @click.away="open = false"
             style="display: none;"
             class="md:hidden bg-[#143D99] border-t border-white/15 px-4 pt-2.5 pb-5 space-y-1 shadow-xl">
            
            <a href="{{ route('public.home') }}#tracking" @click="open = false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-white/90 hover:text-white hover:bg-white/10 font-semibold text-sm transition-colors">
                <i class="fa-solid fa-magnifying-glass w-4 text-center text-[#F7C948]" aria-hidden="true"></i>
                <span>Cek Status Servis</span>
            </a>

            <a href="{{ route('public.home') }}#layanan" @click="open = false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-white/90 hover:text-white hover:bg-white/10 font-semibold text-sm transition-colors">
                <i class="fa-solid fa-screwdriver-wrench w-4 text-center text-[#F7C948]" aria-hidden="true"></i>
                <span>Alur &amp; Layanan</span>
            </a>

            <a href="{{ route('public.home') }}#produk" @click="open = false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-white/90 hover:text-white hover:bg-white/10 font-semibold text-sm transition-colors">
                <i class="fa-solid fa-microchip w-4 text-center text-[#F7C948]" aria-hidden="true"></i>
                <span>Sparepart &amp; Aksesori</span>
            </a>
            <a href="{{ route('public.home') }}#biaya" @click="open = false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-white/90 hover:text-white hover:bg-white/10 font-semibold text-sm transition-colors">
                <i class="fa-solid fa-tags w-4 text-center text-[#F7C948]" aria-hidden="true"></i>
                <span>Tarif Biaya</span>
            </a>
            <a href="{{ route('public.home') }}#lokasi" @click="open = false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-white/90 hover:text-white hover:bg-white/10 font-semibold text-sm transition-colors">
                <i class="fa-solid fa-location-dot w-4 text-center text-[#F7C948]" aria-hidden="true"></i>
                <span>Lokasi Toko</span>
            </a>

            @auth
                <div class="pt-2.5 mt-2 border-t border-white/15">
                    <a href="{{ route('admin.dashboard') }}" @click="open = false" class="flex items-center justify-center gap-2 w-full py-2.5 bg-[#F7C948] hover:bg-[#EDBB2F] text-[#102033] font-bold text-xs rounded-xl shadow-xs transition-colors">
                        <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
                        <span>Dashboard Admin</span>
                    </a>
                </div>
            @endauth
        </div>
    </nav>
</header>