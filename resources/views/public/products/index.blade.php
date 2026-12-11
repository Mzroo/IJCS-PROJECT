<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk & Sparepart - IJCS</title>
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
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col justify-between">

    <!-- NAVBAR GLASSMORPHISM (TOMBOL BERANDA DI KIRI) -->
    <header class="bg-white/80 backdrop-blur-md border-b border-slate-200/60 sticky top-0 z-30 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            
            <!-- Tombol Kembali ke Beranda (Kiri) -->
            <a 
                href="{{ route('public.home') }}#produk" 
                data-smooth-nav
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-100/80 hover:bg-sky-50 text-xs sm:text-sm font-bold text-slate-700 hover:text-sky-600 border border-slate-200/70 hover:border-sky-200 transition-all active:scale-95 group"
            >
                <i class="fa-solid fa-arrow-left text-xs group-hover:-translate-x-0.5 transition-transform"></i>
                <span>Beranda</span>
            </a>

            <!-- Identitas Brand IJCS (Kanan) -->
            <a href="{{ route('public.home') }}" data-smooth-nav class="flex items-center gap-2.5 group">
                <div class="text-right leading-tight">
                    <span class="text-xs sm:text-sm font-black text-slate-900 tracking-tight block">KATALOG IJCS</span>
                    <span class="text-[10px] font-medium text-slate-500 hidden sm:block">Indra Jaya Computer Service</span>
                </div>
                <div class="w-8 h-8 sm:w-9 sm:h-9 bg-gradient-to-tr from-sky-400 to-blue-600 rounded-xl flex items-center justify-center text-white font-black text-xs sm:text-sm shadow-sm shadow-sky-500/20 group-hover:scale-105 transition-transform">
                    IJ
                </div>
            </a>

        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 flex-1 space-y-6 sm:space-y-8">

        <!-- HEADER & FILTER -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-8 shadow-xs space-y-5">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="text-sky-600 font-bold text-xs uppercase tracking-wider block mb-1">
                        Katalog Lengkap
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                        Sparepart & Aksesori Komputer
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Klik produk untuk melihat detail spesifikasi sebelum diarahkan ke pembelian Shopee IJCS.
                    </p>
                </div>
                <span class="text-xs font-bold text-slate-500 shrink-0">
                    Menampilkan <strong class="text-slate-900">{{ $products->total() }}</strong> produk
                </span>
            </div>

            <form action="{{ route('public.products.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 pt-2 border-t border-slate-100">
                <div class="sm:col-span-6 relative">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input 
                        type="text" 
                        name="q" 
                        value="{{ request('q') }}" 
                        placeholder="Cari nama produk atau kode (misal: SSD, RAM, Tinta)..." 
                        class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-sky-500 focus:outline-none"
                    >
                </div>

                <div class="sm:col-span-2">
                    <select name="stok" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        <option value="">Semua Stok</option>
                        <option value="ready" @selected(request('stok') === 'ready')>Ready Stock</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <select name="urut" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        <option value="">Terbaru</option>
                        <option value="termurah" @selected(request('urut') === 'termurah')>Harga Termurah</option>
                        <option value="termahal" @selected(request('urut') === 'termahal')>Harga Termahal</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs py-2.5 px-4 rounded-xl transition cursor-pointer">
                        Terapkan
                    </button>
                    @if (request()->hasAny(['q', 'stok', 'urut']))
                        <a href="{{ route('public.products.index') }}" class="px-3 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold flex items-center justify-center" title="Reset Filter">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- GRID PRODUK: 2 KOLOM DI HP, 4 KOLOM DI DESKTOP -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-6">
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
                    class="group flex flex-col bg-white rounded-2xl border border-slate-200/90 hover:border-sky-400 shadow-2xs hover:shadow-md overflow-hidden transition-all duration-300 text-left"
                >
                    <!-- KOTAK FOTO PERSEGI FULL-BLEED TANPA ICON -->
                    <div class="relative aspect-square w-full bg-[#F6F6F6] border-b border-slate-100 overflow-hidden">
                        
                        <!-- Badge Pojok Kanan Atas -->
                        @if ($product->stock > 0)
                            <span class="absolute top-2.5 right-2.5 sm:top-3 sm:right-3 z-10 bg-emerald-600 text-white text-[10px] font-bold tracking-wide px-2.5 py-0.5 rounded-md shadow-2xs">
                                Ready
                            </span>
                        @else
                            <span class="absolute top-2.5 right-2.5 sm:top-3 sm:right-3 z-10 bg-rose-500 text-white text-[10px] font-bold tracking-wide px-2.5 py-0.5 rounded-md shadow-2xs">
                                Pre-Order
                            </span>
                        @endif

                        @if ($imageUrl)
                            <img 
                                src="{{ $imageUrl }}" 
                                alt="{{ $product->name }}" 
                                class="w-full h-full object-cover object-center block group-hover:scale-105 transition-transform duration-500 ease-out"
                                onerror="this.remove();"
                            >
                        @endif
                    </div>

                    <!-- DETAIL TEKS & TOMBOL DETAIL DI DALAM CARD -->
                    <div class="p-3 sm:p-4 flex-1 flex flex-col justify-between gap-2.5">
                        <div class="space-y-1">
                            <!-- Baris Kode Produk & Status Stok -->
                            <div class="flex items-center gap-1.5 text-[10px] sm:text-[11px] font-mono text-slate-400">
                                <span class="truncate">{{ $product->code }}</span>
                                <span>&bull;</span>
                                <span class="shrink-0">Stok {{ $product->stock }}</span>
                            </div>

                            <!-- Nama Produk -->
                            <h2 class="text-xs sm:text-sm font-medium text-slate-700 group-hover:text-slate-950 transition-colors line-clamp-1">
                                {{ $product->name }}
                            </h2>
                        </div>

                        <!-- Baris Harga & Tombol Detail -->
                        <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
                            <p class="text-xs sm:text-sm font-bold text-slate-900 font-mono truncate">
                                Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}
                            </p>

                            <span class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-slate-900 group-hover:bg-sky-600 text-white text-[10px] sm:text-xs font-semibold transition-colors shrink-0">
                                <span>Detail</span>
                                <i class="fa-solid fa-arrow-right text-[9px] group-hover:translate-x-0.5 transition-transform"></i>
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-2 lg:col-span-4 text-center py-14 bg-white rounded-3xl border border-dashed border-slate-200 space-y-2">
                    <p class="text-xs sm:text-sm font-bold text-slate-600">Produk tidak ditemukan.</p>
                    <p class="text-xs text-slate-400">Coba kata kunci lain atau reset filter pencarian.</p>
                </div>
            @endforelse
        </div>

        @if ($products->hasPages())
            <div class="pt-4">
                {{ $products->links() }}
            </div>
        @endif

    </main>

    <footer class="py-6 text-center text-xs text-slate-400 border-t border-slate-200/60 bg-white mt-12">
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