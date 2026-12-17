<section id="produk" class="scroll-mt-24 w-full min-h-[calc(100vh-6rem)] py-12 md:py-10 flex flex-col justify-center bg-white relative border-b border-[#C6D4E6]">

    <!-- BACKGROUND DOODLE KHUSUS MOBILE -->
    <div 
        aria-hidden="true"
        class="md:hidden pointer-events-none absolute inset-0 opacity-[0.03] overflow-hidden"
        style="background-image: url('{{ asset('images/doodle.jpg') }}'); background-size: 240px 240px; background-repeat: repeat;"
    ></div>

    <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- HEADER & NAVIGASI KATEGORI MINIMALIS -->
        <div class="text-center max-w-xl mx-auto mb-6 sm:mb-8 space-y-2">
            <h2 class="text-2xl sm:text-3xl font-bold text-[#102033] tracking-tight">
                Sparepart &amp; Aksesori
            </h2>

            <!-- Filter Link Horizontal dengan Pemisah Slash (/) -->
            <nav aria-label="Filter produk" class="flex flex-wrap items-center justify-center gap-x-2.5 sm:gap-x-3 gap-y-1.5 text-xs sm:text-sm font-medium text-[#4B6078]">
                <a href="{{ route('public.products.index') }}" class="text-[#1B4FBF] font-bold transition-colors">
                    Semua Produk
                </a>
                <span class="text-[#B8C9DF]">/</span>
                <a href="{{ route('public.products.index', ['stok' => 'ready']) }}" class="hover:text-[#1B4FBF] transition-colors">
                    Ready Stock
                </a>
                <span class="text-[#B8C9DF]">/</span>
                <a href="{{ route('public.products.index', ['urut' => 'termurah']) }}" class="hover:text-[#1B4FBF] transition-colors">
                    Termurah
                </a>
                <span class="text-[#B8C9DF]">/</span>
                <a href="{{ route('public.products.index', ['urut' => 'termahal']) }}" class="hover:text-[#1B4FBF] transition-colors">
                    Termahal
                </a>
            </nav>
        </div>

        <!-- GRID 2 KOLOM DI HP, 4 KOLOM DI DESKTOP -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 py-1">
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
                    class="group min-w-0 w-full flex flex-col bg-white rounded-2xl border border-[#C6D4E6] hover:border-[#1B4FBF] hover:ring-2 hover:ring-[#1B4FBF]/20 hover:shadow-[0_10px_25px_-5px_rgba(27,79,191,0.22)] overflow-hidden transition-all duration-200 text-left focus-visible:outline-3 focus-visible:outline-[#1B4FBF] focus-visible:outline-offset-2"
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
                    <div class="p-2.5 sm:p-3.5 flex-1 min-w-0 flex flex-col justify-between gap-2">
                        <div class="space-y-1 min-w-0">
                            <!-- Baris Kode Produk & Status Stok -->
                            <div class="flex items-center gap-1 text-[9px] sm:text-[11px] font-mono text-[#4B6078] min-w-0">
                                <span class="truncate">{{ $product->code }}</span>
                                <span class="shrink-0">&bull;</span>
                                <span class="shrink-0">Stok {{ $product->stock }}</span>
                            </div>

                            <!-- Nama Produk -->
                            <h3 class="text-xs sm:text-sm font-semibold text-[#102033] group-hover:text-[#1B4FBF] transition-colors truncate sm:whitespace-normal sm:line-clamp-2 leading-snug">
                                {{ $product->name }}
                            </h3>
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
                <div class="col-span-2 lg:col-span-4 text-center py-12 bg-[#F4F7FC] rounded-2xl border border-[#C6D4E6]">
                    <p class="text-xs sm:text-sm text-[#4B6078]">Belum ada produk yang ditampilkan.</p>
                </div>
            @endforelse
        </div>

        <!-- TOMBOL PILL TERPUSAT DI BAWAH -->
        <div class="mt-7 sm:mt-8 text-center">
            <a 
                href="{{ route('public.products.index') }}" 
                class="inline-flex items-center justify-center gap-2 px-7 py-2.5 rounded-full border-2 border-[#C6D4E6] hover:border-[#1B4FBF] bg-white hover:bg-[#F4F7FC] text-xs sm:text-sm font-semibold text-[#102033] hover:text-[#1B4FBF] transition-colors"
            >
                <span>Lihat Semua Produk</span>
                <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
            </a>
        </div>

    </div>
</section>