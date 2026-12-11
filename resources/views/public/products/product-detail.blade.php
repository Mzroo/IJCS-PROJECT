<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Katalog IJCS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col justify-between">

    <!-- NAVBAR -->
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-20">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('public.products.index') }}" class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-slate-600 hover:text-sky-600 transition">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Semua Produk</span>
            </a>
            <a href="{{ route('public.home') }}" class="text-xs font-black text-slate-900 tracking-tight hover:text-sky-600 transition">
                IJCS STORE
            </a>
        </div>
    </header>

    <!-- KONTEN DETAIL PRODUK -->
    <main class="max-w-5xl w-full mx-auto px-4 sm:px-6 py-8 sm:py-12 flex-1 space-y-10">
        @php
            $cleanPath = $product->image_path ? ltrim($product->image_path, '/') : null;
            if ($cleanPath && str_starts_with($cleanPath, 'storage/')) {
                $cleanPath = substr($cleanPath, 8);
            }
            $imageUrl = $cleanPath
                ? (str_starts_with($cleanPath, 'http') ? $cleanPath : asset('storage/' . $cleanPath))
                : null;

            // Ganti URL di bawah dengan link toko utama Shopee IJCS milikmu
            $shopeeStoreUrl = 'https://shopee.co.id/indrajayacomputerservice';
        @endphp

        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-5 sm:p-8 lg:p-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                
                <!-- FOTO PRODUK -->
                <div class="md:col-span-5">
                    <div class="aspect-square rounded-2xl bg-[#F6F6F6] border border-slate-200/80 overflow-hidden flex items-center justify-center">
                        @if ($imageUrl)
                            <img 
                                src="{{ $imageUrl }}" 
                                alt="{{ $product->name }}" 
                                class="w-full h-full object-cover object-center"
                                onerror="this.remove();"
                            >
                        @endif
                    </div>
                </div>

                <!-- INFORMASI & TOMBOL PEMBELIAN SHOPEE -->
                <div class="md:col-span-7 space-y-5">
                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-1 bg-slate-100 text-slate-600 font-mono text-xs font-bold rounded-lg">
                                Kode: {{ $product->code }}
                            </span>
                            @if ($product->stock > 0)
                                <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold rounded-lg">
                                    Stok Tersedia ({{ $product->stock }} unit)
                                </span>
                            @else
                                <span class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold rounded-lg">
                                    Stok Habis / Pre-Order
                                </span>
                            @endif
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 leading-tight">
                            {{ $product->name }}
                        </h1>

                        <p class="text-2xl sm:text-3xl font-black text-sky-600 font-mono pt-1">
                            Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 space-y-2">
                        <h2 class="text-xs font-black uppercase tracking-wider text-slate-400">Deskripsi & Spesifikasi</h2>
                        <div class="text-xs sm:text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                            {{ $product->description ?: 'Produk sparepart/aksesori original dari Indra Jaya Computer Service. Silakan kunjungi etalase Shopee IJCS untuk informasi varian dan pemesanan.' }}
                        </div>
                    </div>

                    <!-- TOMBOL AKSI SHOPEE (PRODUK & TOKO RESMI) -->
                    <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row gap-3">
                        @if ($product->shopee_url)
                            <a 
                                href="{{ $product->shopee_url }}" 
                                target="_blank" 
                                rel="noopener noreferrer"
                                class="flex-1 bg-[#EE4D2D] hover:bg-[#d73211] text-white font-black text-xs sm:text-sm py-3.5 px-6 rounded-2xl shadow-lg shadow-orange-500/20 flex items-center justify-center gap-2.5 transition active:scale-95"
                            >
                                <!-- Ikon Tas Belanja Shopee -->
                                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 2a4 4 0 0 0-4 4H5.2A1.2 1.2 0 0 0 4 7.1L3 20.6A1.4 1.4 0 0 0 4.4 22h15.2a1.4 1.4 0 0 0 1.4-1.4L20 7.1A1.2 1.2 0 0 0 18.8 6H16a4 4 0 0 0-4-4zm0 1.8A2.2 2.2 0 0 1 14.2 6H9.8A2.2 2.2 0 0 1 12 3.8zm.1 6.4c1.7 0 3 .7 3.6 1.5l-1.1 1.1c-.5-.6-1.4-1.1-2.5-1.1-1.2 0-2 .5-2 1.3 0 .8.8 1.1 2.2 1.4 2 .4 3.5 1.1 3.5 2.9 0 1.8-1.5 3-3.8 3-1.9 0-3.3-.7-4.1-1.7l1.2-1.1c.6.8 1.6 1.3 2.9 1.3 1.3 0 2.1-.6 2.1-1.4 0-.8-.7-1.1-2.2-1.5-1.9-.4-3.5-1-3.5-2.8 0-1.7 1.5-2.9 3.7-2.9z"/>
                                </svg>
                                <span>Beli Produk di Shopee</span>
                            </a>
                        @endif

                        <a 
                            href="{{ $shopeeStoreUrl }}" 
                            target="_blank" 
                            rel="noopener noreferrer"
                            class="{{ $product->shopee_url ? 'sm:w-auto bg-orange-50 hover:bg-orange-100 text-[#EE4D2D] border border-orange-200' : 'flex-1 bg-[#EE4D2D] hover:bg-[#d73211] text-white shadow-lg shadow-orange-500/20' }} font-bold text-xs sm:text-sm py-3.5 px-6 rounded-2xl flex items-center justify-center gap-2.5 transition active:scale-95"
                        >
                            <!-- Ikon Toko / Shopee -->
                            <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 2a4 4 0 0 0-4 4H5.2A1.2 1.2 0 0 0 4 7.1L3 20.6A1.4 1.4 0 0 0 4.4 22h15.2a1.4 1.4 0 0 0 1.4-1.4L20 7.1A1.2 1.2 0 0 0 18.8 6H16a4 4 0 0 0-4-4zm0 1.8A2.2 2.2 0 0 1 14.2 6H9.8A2.2 2.2 0 0 1 12 3.8zm.1 6.4c1.7 0 3 .7 3.6 1.5l-1.1 1.1c-.5-.6-1.4-1.1-2.5-1.1-1.2 0-2 .5-2 1.3 0 .8.8 1.1 2.2 1.4 2 .4 3.5 1.1 3.5 2.9 0 1.8-1.5 3-3.8 3-1.9 0-3.3-.7-4.1-1.7l1.2-1.1c.6.8 1.6 1.3 2.9 1.3 1.3 0 2.1-.6 2.1-1.4 0-.8-.7-1.1-2.2-1.5-1.9-.4-3.5-1-3.5-2.8 0-1.7 1.5-2.9 3.7-2.9z"/>
                            </svg>
                            <span>{{ $product->shopee_url ? 'Kunjungi Toko Shopee' : 'Beli di Toko Shopee IJCS' }}</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <!-- PRODUK LAINNYA -->
        @if ($relatedProducts->isNotEmpty())
            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base sm:text-lg font-black text-slate-900">Produk Lainnya</h2>
                    <a href="{{ route('public.products.index') }}" class="text-xs font-bold text-sky-600 hover:underline">Lihat Semua</a>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5 sm:gap-5">
                    @foreach ($relatedProducts as $item)
                        @php
                            $itemCleanPath = $item->image_path ? ltrim($item->image_path, '/') : null;
                            if ($itemCleanPath && str_starts_with($itemCleanPath, 'storage/')) {
                                $itemCleanPath = substr($itemCleanPath, 8);
                            }
                            $itemImageUrl = $itemCleanPath
                                ? (str_starts_with($itemCleanPath, 'http') ? $itemCleanPath : asset('storage/' . $itemCleanPath))
                                : null;
                        @endphp

                        <a href="{{ route('public.products.show', $item->code) }}" class="bg-white rounded-2xl border border-slate-200/80 hover:border-sky-300 overflow-hidden transition flex flex-col justify-between group">
                            <div>
                                <div class="aspect-square bg-[#F6F6F6] border-b border-slate-100 overflow-hidden">
                                    @if ($itemImageUrl)
                                        <img 
                                            src="{{ $itemImageUrl }}" 
                                            alt="{{ $item->name }}" 
                                            class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300"
                                            onerror="this.remove();"
                                        >
                                    @endif
                                </div>
                                <div class="p-3">
                                    <h3 class="text-xs font-bold text-slate-900 line-clamp-1 group-hover:text-sky-600">{{ $item->name }}</h3>
                                    <p class="text-xs font-black text-sky-600 font-mono mt-1.5">
                                        Rp {{ number_format((float) $item->selling_price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    <footer class="py-6 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} IJCS - Indra Jaya Computer Service
    </footer>

</body>
</html>