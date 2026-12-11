<section id="produk" class="py-14 md:py-24 bg-white relative overflow-hidden">

    <!-- BACKGROUND DOODLE KHUSUS MOBILE -->
    <div 
        aria-hidden="true"
        class="md:hidden pointer-events-none absolute inset-0 opacity-[0.04]"
        style="background-image: url('{{ asset('images/doodle.jpg') }}'); background-size: 240px 240px; background-repeat: repeat;"
    ></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- HEADER & NAVIGASI KATEGORI MINIMALIS -->
        <div class="text-center max-w-xl mx-auto mb-10 sm:mb-14 space-y-4">
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                Sparepart & Aksesori
            </h2>

            <!-- Filter Link Horizontal dengan Pemisah Slash (/) -->
            <nav class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1.5 text-xs sm:text-sm font-medium text-slate-400">
                <a href="{{ route('public.products.index') }}" class="text-slate-900 font-bold transition">
                    Semua Produk
                </a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('public.products.index', ['stok' => 'ready']) }}" class="hover:text-slate-800 transition">
                    Ready Stock
                </a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('public.products.index', ['urut' => 'termurah']) }}" class="hover:text-slate-800 transition">
                    Termurah
                </a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('public.products.index', ['urut' => 'termahal']) }}" class="hover:text-slate-800 transition">
                    Termahal
                </a>
            </nav>
        </div>

        <!-- GRID 4 PRODUK: 2 KOLOM x 2 BARIS DI HP, 4 KOLOM x 1 BARIS DI DESKTOP -->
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
                    class="group flex flex-col bg-white rounded-2xl border border-slate-200/90 hover:border-sky-400 shadow-2xs hover:shadow-md overflow-hidden transition-all duration-300 text-left"
                >
                    <!-- KOTAK FOTO PERSEGI FULL-BLEED -->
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
                            <h3 class="text-xs sm:text-sm font-medium text-slate-700 group-hover:text-slate-950 transition-colors line-clamp-1">
                                {{ $product->name }}
                            </h3>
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
                <div class="col-span-2 lg:col-span-4 text-center py-12 bg-[#F6F6F6] rounded-2xl border border-slate-200">
                    <p class="text-xs sm:text-sm text-slate-500">Belum ada produk yang ditampilkan.</p>
                </div>
            @endforelse
        </div>

        <!-- TOMBOL PILL TERPUSAT DI BAWAH -->
        <div class="mt-12 sm:mt-16 text-center">
            <a 
                href="{{ route('public.products.index') }}" 
                class="inline-flex items-center justify-center px-8 py-2.5 rounded-full border border-slate-300 hover:border-slate-900 bg-white text-xs sm:text-sm font-medium text-slate-700 hover:text-slate-950 transition-all duration-200"
            >
                Lihat Semua Produk
            </a>
        </div>

    </div>
</section>