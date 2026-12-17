<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk &amp; Sparepart - IJCS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @view-transition {
            navigation: auto;
        }
        body {
            opacity: 0;
            transition: opacity 0.12s ease-out;
        }
        body.page-ready {
            opacity: 1;
        }
        body.page-leaving {
            opacity: 0;
        }
    </style>
</head>
<body class="bg-[#F4F7FC] text-[#102033] font-sans min-h-screen flex flex-col justify-between">

    <!-- NAVBAR GLASSMORPHISM (TOMBOL BERANDA DI KIRI) -->
    <header class="bg-white/90 backdrop-blur-md border-b border-[#C6D4E6] sticky top-0 z-30 transition-all">
        <div class="max-w-6xl mx-auto px-3 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            
            <!-- Tombol Kembali ke Beranda (Kiri) -->
            <a 
                href="{{ route('public.home') }}#produk" 
                data-smooth-nav
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#EEF3FA] hover:bg-[#DCE6F7] text-xs sm:text-sm font-bold text-[#102033] hover:text-[#1B4FBF] border border-[#C6D4E6] transition-all active:scale-95 group"
            >
                <i class="fa-solid fa-arrow-left text-xs group-hover:-translate-x-0.5 transition-transform"></i>
                <span>Beranda</span>
            </a>

            <!-- Identitas Brand IJCS (Kanan) -->
            <a href="{{ route('public.home') }}" data-smooth-nav class="flex items-center gap-2.5 group">
                <div class="text-right leading-tight">
                    <span class="text-xs sm:text-sm font-black text-[#102033] tracking-tight block">KATALOG IJCS</span>
                    <span class="text-[10px] font-medium text-[#4B6078] hidden sm:block">Indra Jaya Computer Service</span>
                </div>
                <div class="w-8 h-8 sm:w-9 sm:h-9 bg-[#1B4FBF] rounded-xl flex items-center justify-center text-white font-black text-xs sm:text-sm shadow-xs group-hover:scale-105 transition-transform">
                    IJ
                </div>
            </a>

        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="max-w-6xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-7 sm:py-12 flex-1 space-y-6 sm:space-y-8">

        <!-- HEADER & FILTER -->
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-[#C6D4E6] p-4 sm:p-8 shadow-2xs space-y-5">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 sm:gap-4">
                <div>
                    <span class="text-[#1B4FBF] font-bold text-xs uppercase tracking-wider block mb-1">
                        Katalog Lengkap
                    </span>
                    <h1 class="text-xl sm:text-3xl font-black text-[#102033] tracking-tight">
                        Sparepart &amp; Aksesori Komputer
                    </h1>
                    <p class="text-xs sm:text-sm text-[#4B6078] mt-1">
                        Klik produk untuk melihat detail spesifikasi sebelum diarahkan ke pembelian Shopee IJCS.
                    </p>
                </div>
                <span class="text-xs font-semibold text-[#4B6078] shrink-0">
                    Menampilkan <strong class="text-[#102033]">{{ $products->total() }}</strong> produk
                </span>
            </div>

            <form action="{{ route('public.products.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 sm:gap-3 pt-3 border-t border-[#E4ECF7]">
                <div class="sm:col-span-6 relative">
                    <i class="fa-solid fa-magnifying-glass text-[#8A9CB0] text-xs absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input 
                        type="text" 
                        name="q" 
                        value="{{ request('q') }}" 
                        placeholder="Cari nama produk atau kode (misal: SSD, RAM, Tinta)..." 
                        class="w-full pl-9 pr-4 py-2.5 bg-[#F4F7FC] border border-[#C6D4E6] rounded-xl text-xs font-semibold text-[#102033] placeholder:text-[#8A9CB0] focus:border-[#1B4FBF] focus:bg-white focus:outline-none transition-colors"
                    >
                </div>

                <div class="sm:col-span-2">
                    <select name="stok" class="w-full py-2.5 px-3 bg-[#F4F7FC] border border-[#C6D4E6] rounded-xl text-xs font-bold text-[#102033] focus:border-[#1B4FBF] focus:bg-white focus:outline-none transition-colors">
                        <option value="">Semua Stok</option>
                        <option value="ready" @selected(request('stok') === 'ready')>Ready Stock</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <select name="urut" class="w-full py-2.5 px-3 bg-[#F4F7FC] border border-[#C6D4E6] rounded-xl text-xs font-bold text-[#102033] focus:border-[#1B4FBF] focus:bg-white focus:outline-none transition-colors">
                        <option value="">Terbaru</option>
                        <option value="termurah" @selected(request('urut') === 'termurah')>Harga Termurah</option>
                        <option value="termahal" @selected(request('urut') === 'termahal')>Harga Termahal</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 bg-[#1B4FBF] hover:bg-[#143D99] text-white font-bold text-xs py-2.5 px-4 rounded-xl transition-colors cursor-pointer">
                        Terapkan
                    </button>
                    @if (request()->hasAny(['q', 'stok', 'urut']))
                        <a href="{{ route('public.products.index') }}" class="px-3 py-2.5 bg-[#EEF3FA] hover:bg-[#DCE6F7] text-[#4B6078] hover:text-[#1B4FBF] border border-[#C6D4E6] rounded-xl text-xs font-bold flex items-center justify-center transition-colors" title="Reset Filter">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- GRID PRODUK: 2 KOLOM DI HP, 4 KOLOM DI DESKTOP -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-5">
            @forelse ($products as $product)
                @php
                    $cleanPath = $product->image_path ? ltrim($product->image_path, '/') : null;
                    if ($cleanPath && str_starts_with($cleanPath, 'storage/')) {
                        $cleanPath = substr($cleanPath, 8);
                    }
                    $imageUrl = $cleanPath
                        ? (str_starts_with($cleanPath, 'http') ? $cleanPath : asset('storage/' . $cleanPath))
                        : null;
                @endphp

                <a 
                    href="{{ route('public.products.show', $product->code) }}" 
                    data-smooth-nav
                    class="group min-w-0 w-full flex flex-col bg-white rounded-2xl border border-[#C6D4E6] hover:border-[#1B4FBF] hover:-translate-y-0.5 hover:shadow-[0_14px_28px_-16px_rgba(27,79,191,0.32)] overflow-hidden transition-all duration-200 text-left focus-visible:outline-3 focus-visible:outline-[#1B4FBF] focus-visible:outline-offset-2"
                >
                    <!-- KOTAK FOTO FULL-BLEED TANPA PADDING -->
                    <div class="relative aspect-square w-full bg-white border-b border-[#E4ECF7] overflow-hidden flex items-center justify-center">
                        
                        <!-- Badge Pojok Kanan Atas -->
                        @if ($product->stock > 0)
                            <span class="absolute top-2.5 right-2.5 z-10 bg-emerald-600 text-white text-[9px] sm:text-[10px] font-bold tracking-wide px-2.5 py-0.5 rounded-lg shadow-xs">
                                Ready
                            </span>
                        @else
                            <span class="absolute top-2.5 right-2.5 z-10 bg-rose-600 text-white text-[9px] sm:text-[10px] font-bold tracking-wide px-2.5 py-0.5 rounded-lg shadow-xs">
                                Pre-Order
                            </span>
                        @endif

                        @if ($imageUrl)
                            <img 
                                src="{{ $imageUrl }}" 
                                alt="{{ $product->name }}" 
                                loading="lazy"
                                decoding="async"
                                class="w-full h-full object-cover object-center block group-hover:scale-105 transition-transform duration-300"
                                onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                            >
                        @endif

                        <!-- Fallback Icon Jika Gambar Kosong / Error -->
                        <div class="{{ $imageUrl ? 'hidden' : 'flex' }} w-full h-full bg-[#F4F7FC] flex-col items-center justify-center text-[#93A4B8] text-center p-4">
                            <i class="fa-solid fa-microchip text-2xl sm:text-3xl mb-1 text-[#B2C3D9]" aria-hidden="true"></i>
                            <span class="text-[9px] sm:text-[10px] font-medium">Sparepart IJCS</span>
                        </div>
                    </div>

                    <!-- DETAIL TEKS & TOMBOL DETAIL SEJAJAR -->
                    <div class="p-2.5 sm:p-4 flex-1 min-w-0 flex flex-col justify-between gap-2 sm:gap-2.5">
                        <div class="space-y-1 min-w-0">
                            <!-- Baris Kode Produk & Status Stok -->
                            <div class="flex items-center gap-1 text-[9px] sm:text-[11px] font-mono text-[#4B6078] min-w-0">
                                <span class="truncate">{{ $product->code }}</span>
                                <span class="shrink-0">&bull;</span>
                                <span class="shrink-0">Stok {{ $product->stock }}</span>
                            </div>

                            <!-- Nama Produk -->
                            <h2 class="text-xs sm:text-sm font-semibold text-[#102033] group-hover:text-[#1B4FBF] transition-colors truncate sm:whitespace-normal sm:line-clamp-2 leading-snug">
                                {{ $product->name }}
                            </h2>
                        </div>

                        <!-- Baris Harga & Tombol Detail Sejajar -->
                        <div class="pt-2 border-t border-[#E4ECF7] flex items-center justify-between gap-1.5 min-w-0">
                            <p class="text-[11px] sm:text-sm font-bold text-[#102033] font-mono truncate min-w-0">
                                Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}
                            </p>

                            <span class="inline-flex items-center gap-1 px-2 sm:px-2.5 py-1 sm:py-1.5 rounded-lg bg-[#1B4FBF] group-hover:bg-[#143D99] text-white text-[10px] sm:text-xs font-semibold transition-colors shrink-0">
                                <span>Detail</span>
                                <i class="fa-solid fa-arrow-right text-[8px] sm:text-[9px] group-hover:translate-x-0.5 transition-transform" aria-hidden="true"></i>
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-2 lg:col-span-4 text-center py-14 bg-white rounded-3xl border border-dashed border-[#C6D4E6] space-y-2">
                    <p class="text-xs sm:text-sm font-bold text-[#102033]">Produk tidak ditemukan.</p>
                    <p class="text-xs text-[#4B6078]">Coba kata kunci lain atau reset filter pencarian.</p>
                </div>
            @endforelse
        </div>

        @if ($products->hasPages())
            <div class="pt-4">
                {{ $products->links() }}
            </div>
        @endif

    </main>

    <footer class="py-6 text-center text-xs text-[#4B6078] border-t border-[#C6D4E6] bg-white mt-12">
        &copy; {{ date('Y') }} IJCS - Indra Jaya Computer Service
    </footer>

    <!-- SCRIPT TRANSISI HALAMAN RINGAN & CEPAT (90ms) -->
    <script>
        requestAnimationFrame(() => document.body.classList.add('page-ready'));

        document.querySelectorAll('a[data-smooth-nav]').forEach(link => {
            link.addEventListener('click', (e) => {
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                e.preventDefault();
                const targetUrl = link.href;
                document.body.classList.remove('page-ready');
                document.body.classList.add('page-leaving');
                setTimeout(() => {
                    window.location.href = targetUrl;
                }, 90);
            });
        });

        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                document.body.classList.remove('page-leaving');
                document.body.classList.add('page-ready');
            }
        });
    </script>

</body>
</html>