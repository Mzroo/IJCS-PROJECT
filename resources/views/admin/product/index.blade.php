@extends('layouts.admin')

@section('title', 'Manajemen Produk')

@section('content')
@php
    $pageIds = $products->pluck('id')->map(fn ($id) => (string) $id)->values();
    $pageProducts = $products->mapWithKeys(fn ($p) => [
        (string) $p->id => [
            'name' => $p->name,
            'code' => $p->code,
        ],
    ]);
@endphp

<div
    x-data="{
        selectedIds: [],
        allIds: @js($pageIds),
        productMap: @js($pageProducts),
        confirmBulkDelete: false,
        isBulkDeleting: false,
        copiedCode: null,
        actionModal: {
            open: false,
            type: 'delete', // 'delete' | 'toggle'
            url: '',
            title: '',
            badge: '',
            message: '',
            productName: '',
            productCode: '',
            confirmText: '',
            isSubmitting: false
        },
        get isAllSelected() {
            return this.allIds.length > 0 && this.allIds.every(id => this.selectedIds.includes(id));
        },
        get selectedItems() {
            return this.selectedIds.map(id => this.productMap[id]).filter(Boolean);
        },
        toggleAll() {
            if (this.isAllSelected) {
                this.selectedIds = [];
            } else {
                this.selectedIds = [...this.allIds];
            }
        },
        copyCode(code) {
            navigator.clipboard?.writeText(code);
            this.copiedCode = code;
            setTimeout(() => {
                if (this.copiedCode === code) this.copiedCode = null;
            }, 1500);
        },
        openSingleDeleteModal(url, name, code) {
            this.actionModal = {
                open: true,
                type: 'delete',
                url: url,
                title: 'Hapus Produk Ini?',
                badge: 'Konfirmasi Hapus Permanen',
                message: 'Data produk, harga, dan stoknya akan dihapus permanen dari sistem. Tindakan ini tidak dapat dibatalkan.',
                productName: name,
                productCode: code,
                confirmText: 'Ya, Hapus Produk',
                isSubmitting: false
            };
        },
        openToggleModal(url, name, code, isActive) {
            this.actionModal = {
                open: true,
                type: 'toggle',
                url: url,
                title: isActive ? 'Nonaktifkan Produk?' : 'Aktifkan Kembali Produk?',
                badge: isActive ? 'Nonaktifkan Tampilan' : 'Aktifkan Produk',
                message: isActive
                    ? 'Produk yang dinonaktifkan tidak akan muncul di katalog publik, namun riwayat datanya tetap tersimpan.'
                    : 'Produk akan kembali aktif dan tampil di katalog maupun pilihan stok bengkel.',
                productName: name,
                productCode: code,
                confirmText: isActive ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan',
                isSubmitting: false
            };
        }
    }"
    class="space-y-5 sm:space-y-6"
>
    @if ($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm rounded-2xl font-semibold space-y-1">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-rose-600 text-base"></i>
                <span>Terjadi kesalahan input data:</span>
            </div>
            <ul class="list-disc list-inside text-xs pl-6 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- HEADER PAGE -->
    <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Manajemen Produk</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola data produk, harga, stok, link Shopee, dan status ketersediaan produk.</p>
        </div>
        <button onclick="openCreateModal()" class="w-full sm:w-auto justify-center px-4 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl transition shadow-md shadow-sky-600/20 flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-box-open"></i>
            <span>Tambah Produk Baru</span>
        </button>
    </div>

    <!-- MINI STATS RINGKAS -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Produk</p>
                <p class="text-xl font-black text-slate-900 mt-0.5">{{ $counts['all'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Produk Aktif</p>
                <p class="text-xl font-black text-emerald-600 mt-0.5">{{ $counts['active'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Stok Menipis</p>
                <p class="text-xl font-black {{ $counts['low_stock'] > 0 ? 'text-rose-600' : 'text-slate-900' }} mt-0.5">{{ $counts['low_stock'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-sm">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Link Shopee</p>
                <p class="text-xl font-black text-[#EE4D2D] mt-0.5">{{ $counts['shopee'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#EE4D2D] flex items-center justify-center text-sm">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
        </div>
    </div>

    <!-- FILTER TAB + COUNTER & PENCARIAN -->
    <div class="bg-white p-3.5 sm:p-4 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3.5">
        <div class="flex items-center gap-1.5 bg-slate-100 p-1.5 rounded-2xl text-xs font-bold overflow-x-auto">
            <a href="{{ route('admin.products.index', ['tab' => 'all', 'search' => request('search')]) }}" class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 whitespace-nowrap {{ $tab === 'all' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-900' }}">
                <span>Semua</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $tab === 'all' ? 'bg-slate-200 text-slate-800' : 'bg-slate-200/80 text-slate-600' }}">{{ $counts['all'] }}</span>
            </a>
            <a href="{{ route('admin.products.index', ['tab' => 'active', 'search' => request('search')]) }}" class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 whitespace-nowrap {{ $tab === 'active' ? 'bg-white text-emerald-600 shadow-xs' : 'text-slate-500 hover:text-slate-900' }}">
                <span>Aktif</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $tab === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200/80 text-slate-600' }}">{{ $counts['active'] }}</span>
            </a>
            <a href="{{ route('admin.products.index', ['tab' => 'low_stock', 'search' => request('search')]) }}" class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 whitespace-nowrap {{ $tab === 'low_stock' ? 'bg-white text-rose-600 shadow-xs' : 'text-slate-500 hover:text-slate-900' }}">
                <span>Stok Menipis</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $tab === 'low_stock' ? 'bg-rose-100 text-rose-700' : 'bg-slate-200/80 text-slate-600' }}">{{ $counts['low_stock'] }}</span>
            </a>
            <a href="{{ route('admin.products.index', ['tab' => 'internal', 'search' => request('search')]) }}" class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 whitespace-nowrap {{ $tab === 'internal' ? 'bg-white text-sky-600 shadow-xs' : 'text-slate-500 hover:text-slate-900' }}">
                <span>Internal</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $tab === 'internal' ? 'bg-sky-100 text-sky-700' : 'bg-slate-200/80 text-slate-600' }}">{{ $counts['internal'] }}</span>
            </a>
            <a href="{{ route('admin.products.index', ['tab' => 'inactive', 'search' => request('search')]) }}" class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 whitespace-nowrap {{ $tab === 'inactive' ? 'bg-white text-slate-700 shadow-xs' : 'text-slate-500 hover:text-slate-900' }}">
                <span>Nonaktif</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $tab === 'inactive' ? 'bg-slate-200 text-slate-700' : 'bg-slate-200/80 text-slate-600' }}">{{ $counts['inactive'] }}</span>
            </a>
        </div>

        <form action="{{ route('admin.products.index') }}" method="GET" class="relative flex-1 max-w-md">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode atau nama produk..." class="w-full pl-9 pr-8 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-sky-500">
                @if ($search)
                    <a href="{{ route('admin.products.index', ['tab' => $tab]) }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- ACTION BAR HAPUS MASSAL -->
    <div
        x-show="selectedIds.length > 0"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        style="display: none;"
        class="bg-rose-50 border border-rose-200 rounded-2xl px-4 py-3 flex flex-wrap items-center justify-between gap-3 shadow-xs"
    >
        <div class="flex items-center gap-2.5 text-xs font-bold text-rose-800">
            <span class="w-6 h-6 rounded-lg bg-rose-600 text-white flex items-center justify-center text-[11px]" x-text="selectedIds.length"></span>
            <span>produk dipilih</span>
        </div>

        <div class="flex items-center gap-2">
            <button
                type="button"
                @click="selectedIds = []"
                class="px-3 py-2 bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-bold rounded-xl transition cursor-pointer"
            >
                Batal Pilih
            </button>
            <button
                type="button"
                @click="confirmBulkDelete = true"
                class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition shadow-sm flex items-center gap-1.5 cursor-pointer"
            >
                <i class="fa-solid fa-trash-can"></i>
                <span>Hapus Terpilih</span>
            </button>
        </div>
    </div>

    <!-- KONTAINER PRODUK (MOBILE CARD + DESKTOP TABLE) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">

        <!-- BAR PILIH SEMUA KHUSUS MOBILE (< MD) -->
        @if ($products->count() > 0)
            <div class="md:hidden px-4 py-3 bg-slate-50/90 border-b border-slate-200/80 flex items-center justify-between">
                <label class="inline-flex items-center gap-2.5 text-xs font-bold text-slate-700 cursor-pointer select-none">
                    <input
                        type="checkbox"
                        :checked="isAllSelected"
                        @change="toggleAll()"
                        class="w-4 h-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500 cursor-pointer"
                    >
                    <span>Pilih Semua di Halaman Ini ({{ $products->count() }})</span>
                </label>
                <span class="text-[11px] font-semibold text-slate-400">
                    Hal. {{ $products->currentPage() }}/{{ $products->lastPage() }}
                </span>
            </div>
        @endif

        <!-- 1. TAMPILAN MOBILE: CARD PRODUK (< MD) -->
        <div class="md:hidden divide-y divide-slate-100">
            @forelse ($products as $product)
                @php
                    $pid = (string) $product->id;
                    $margin = (float) $product->selling_price - (float) $product->cost_price;
                @endphp
                <div
                    :class="selectedIds.includes('{{ $pid }}') ? 'bg-sky-50/50' : 'bg-white'"
                    class="p-4 space-y-3 transition-colors"
                >
                    <div class="flex items-start gap-3">
                        <input
                            type="checkbox"
                            value="{{ $pid }}"
                            x-model="selectedIds"
                            class="mt-1 w-4 h-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500 cursor-pointer shrink-0"
                            aria-label="Pilih produk {{ $product->name }}"
                        >

                        @if ($product->image_path)
                            <img
                                src="{{ asset('storage/' . ltrim($product->image_path, '/')) }}"
                                alt="Gambar {{ $product->name }}"
                                loading="lazy"
                                decoding="async"
                                class="w-14 h-14 object-cover rounded-xl border border-slate-200 shrink-0"
                                onerror="this.onerror=null; this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');"
                            >
                            <div class="hidden w-14 h-14 rounded-xl border border-rose-200 bg-rose-50 text-rose-400 items-center justify-center shrink-0">
                                <i class="fa-solid fa-image"></i>
                            </div>
                        @else
                            <div class="w-14 h-14 rounded-xl border border-slate-200 bg-slate-50 text-slate-400 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-image"></i>
                            </div>
                        @endif

                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <h3 class="text-xs font-black text-slate-900 truncate">{{ $product->name }}</h3>
                                    <button type="button" @click="copyCode('{{ $product->code }}')" class="text-[10px] font-mono font-bold text-sky-600 hover:text-sky-700 mt-0.5 inline-flex items-center gap-1 cursor-pointer" title="Klik untuk salin kode produk">
                                        <span>{{ $product->code }}</span>
                                        <i class="fa-regular text-[9px]" :class="copiedCode === '{{ $product->code }}' ? 'fa-circle-check text-emerald-600' : 'fa-copy text-slate-400'"></i>
                                    </button>
                                </div>

                                @if ($product->is_active)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[9px] font-black rounded-lg uppercase shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Aktif</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-rose-50 text-rose-700 border border-rose-200 text-[9px] font-black rounded-lg uppercase shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        <span>Nonaktif</span>
                                    </span>
                                @endif
                            </div>

                            @if ($product->description)
                                <p class="text-[11px] text-slate-500 line-clamp-1 mt-1">{{ $product->description }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-2 bg-slate-50/90 p-2.5 rounded-2xl border border-slate-100 text-[11px]">
                        <div>
                            <span class="text-[9px] font-bold uppercase text-slate-400 block">Modal</span>
                            <span class="font-semibold text-slate-600">Rp {{ number_format((float) $product->cost_price, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold uppercase text-slate-400 block">Jual &amp; Laba</span>
                            <span class="font-black text-slate-900 block">Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}</span>
                            <span class="text-[9px] font-bold {{ $margin >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $margin >= 0 ? '+' : '' }}Rp {{ number_format($margin, 0, ',', '.') }}
                            </span>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold uppercase text-slate-400 block">Stok</span>
                            <div class="flex items-center gap-1">
                                <span class="font-black {{ $product->stock <= $product->min_stock ? 'text-rose-600' : 'text-slate-700' }}">{{ $product->stock }}</span>
                                <span class="text-[10px] text-slate-400">/ {{ $product->min_stock }}</span>
                            </div>
                            @if ($product->stock <= 0)
                                <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded bg-rose-100 text-rose-700 text-[8px] font-black uppercase">HABIS</span>
                            @elseif ($product->stock <= $product->min_stock)
                                <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded bg-amber-100 text-amber-700 text-[8px] font-black uppercase">MENIPIS</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-0.5">
                        <div>
                            @if ($product->shopee_url)
                                <a href="{{ $product->shopee_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-orange-50 hover:bg-orange-100 text-[#EE4D2D] border border-orange-200 text-[10px] font-black rounded-xl transition">
                                    <i class="fa-solid fa-bag-shopping"></i>
                                    <span>Shopee</span>
                                </a>
                            @else
                                <span class="text-[10px] font-semibold text-slate-400 bg-slate-100 px-2.5 py-1 rounded-lg">Internal Bengkel</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-1.5">
                            <button type="button" onclick="openEditModal({{ Js::from($product) }})" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl transition cursor-pointer" title="Edit Produk">
                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                            </button>

                            <button
                                type="button"
                                @click='openToggleModal(@json(route("admin.products.toggle-status", $product->id)), @json($product->name), @json($product->code), {{ $product->is_active ? "true" : "false" }})'
                                class="p-2 {{ $product->is_active ? 'bg-amber-50 hover:bg-amber-100 text-amber-600' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-600' }} rounded-xl transition cursor-pointer"
                                title="{{ $product->is_active ? 'Nonaktifkan Produk' : 'Aktifkan Produk' }}"
                            >
                                <i class="fa-solid {{ $product->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }} text-xs"></i>
                            </button>

                            <button
                                type="button"
                                @click='openSingleDeleteModal(@json(route("admin.products.destroy", $product->id)), @json($product->name), @json($product->code))'
                                class="p-2 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl transition cursor-pointer"
                                title="Hapus Produk"
                            >
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-12 px-4 text-center text-slate-400">
                    <i class="fa-solid fa-box-open text-3xl mb-3"></i>
                    <p class="text-xs font-bold">Tidak ada data produk yang cocok.</p>
                </div>
            @endforelse
        </div>

        <!-- 2. TAMPILAN DESKTOP: TABEL LENGKAP + CHECKBOX (>= MD) -->
        <div class="hidden md:block p-6 pb-2">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                            <th class="py-3 pl-4 pr-2 w-10 rounded-l-xl">
                                <input
                                    type="checkbox"
                                    :checked="isAllSelected"
                                    @change="toggleAll()"
                                    class="w-4 h-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500 cursor-pointer"
                                    title="Pilih Semua"
                                    aria-label="Pilih semua produk di halaman ini"
                                >
                            </th>
                            <th class="py-3 px-4">Gambar</th>
                            <th class="py-3 px-4">Kode / Nama Produk</th>
                            <th class="py-3 px-4">Harga Modal</th>
                            <th class="py-3 px-4">Harga Jual &amp; Laba</th>
                            <th class="py-3 px-4">Stok</th>
                            <th class="py-3 px-4">Link Shopee</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right rounded-r-xl">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($products as $product)
                            @php
                                $pid = (string) $product->id;
                                $margin = (float) $product->selling_price - (float) $product->cost_price;
                            @endphp
                            <tr
                                :class="selectedIds.includes('{{ $pid }}') ? 'bg-sky-50/60' : 'hover:bg-slate-50/80'"
                                class="transition"
                            >
                                <td class="py-3.5 pl-4 pr-2">
                                    <input
                                        type="checkbox"
                                        value="{{ $pid }}"
                                        x-model="selectedIds"
                                        class="w-4 h-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500 cursor-pointer"
                                        aria-label="Pilih produk {{ $product->name }}"
                                    >
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($product->image_path)
                                        <img
                                            src="{{ asset('storage/' . ltrim($product->image_path, '/')) }}"
                                            alt="Gambar {{ $product->name }}"
                                            loading="lazy"
                                            decoding="async"
                                            class="w-12 h-12 object-cover rounded-xl border border-slate-200"
                                            onerror="this.onerror=null; this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');"
                                        >
                                        <div class="hidden w-12 h-12 rounded-xl border border-rose-200 bg-rose-50 text-rose-400 items-center justify-center" title="File gambar tidak ditemukan di storage">
                                            <i class="fa-solid fa-image"></i>
                                        </div>
                                    @else
                                        <div class="w-12 h-12 rounded-xl border border-slate-200 bg-slate-50 text-slate-400 flex items-center justify-center" title="Belum ada gambar">
                                            <i class="fa-solid fa-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-black text-slate-900">{{ $product->name }}</div>
                                    <button type="button" @click="copyCode('{{ $product->code }}')" class="text-[10px] font-mono font-bold text-sky-600 hover:text-sky-700 mt-0.5 inline-flex items-center gap-1 cursor-pointer" title="Klik untuk salin kode produk">
                                        <span>{{ $product->code }}</span>
                                        <i class="fa-regular text-[9px]" :class="copiedCode === '{{ $product->code }}' ? 'fa-circle-check text-emerald-600' : 'fa-copy text-slate-400'"></i>
                                    </button>
                                    @if ($product->description)
                                        <div class="text-[11px] text-slate-500 mt-1 line-clamp-1 max-w-xs">{{ $product->description }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-medium text-slate-600">Rp {{ number_format((float) $product->cost_price, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900">Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}</div>
                                    <div class="text-[10px] font-bold {{ $margin >= 0 ? 'text-emerald-600' : 'text-rose-600' }} mt-0.5">
                                        {{ $margin >= 0 ? '+' : '' }}Rp {{ number_format($margin, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div>
                                        <span class="font-black {{ $product->stock <= $product->min_stock ? 'text-rose-600' : 'text-slate-700' }}">{{ $product->stock }}</span>
                                        <span class="text-slate-400">/ min. {{ $product->min_stock }}</span>
                                    </div>
                                    @if ($product->stock <= 0)
                                        <span class="inline-block mt-1 px-1.5 py-0.5 rounded bg-rose-100 text-rose-700 text-[9px] font-black uppercase">HABIS</span>
                                    @elseif ($product->stock <= $product->min_stock)
                                        <span class="inline-block mt-1 px-1.5 py-0.5 rounded bg-amber-100 text-amber-700 text-[9px] font-black uppercase">MENIPIS</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($product->shopee_url)
                                        <a href="{{ $product->shopee_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-orange-50 hover:bg-orange-100 text-[#EE4D2D] border border-orange-200 text-[10px] font-black rounded-lg transition whitespace-nowrap" title="Buka halaman produk di Shopee">
                                            <i class="fa-solid fa-bag-shopping"></i>
                                            <span>Buka Shopee</span>
                                        </a>
                                    @else
                                        <span class="text-[11px] font-medium text-slate-400 whitespace-nowrap">Internal Bengkel</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($product->is_active)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-black rounded-lg uppercase">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span>Aktif</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-black rounded-lg uppercase">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            <span>Nonaktif</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button type="button" onclick="openEditModal({{ Js::from($product) }})" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl transition cursor-pointer" title="Edit Produk">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>

                                        <button
                                            type="button"
                                            @click='openToggleModal(@json(route("admin.products.toggle-status", $product->id)), @json($product->name), @json($product->code), {{ $product->is_active ? "true" : "false" }})'
                                            class="p-2 {{ $product->is_active ? 'bg-amber-50 hover:bg-amber-100 text-amber-600' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-600' }} rounded-xl transition cursor-pointer"
                                            title="{{ $product->is_active ? 'Nonaktifkan Produk' : 'Aktifkan Produk' }}"
                                        >
                                            <i class="fa-solid {{ $product->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                        </button>

                                        <button
                                            type="button"
                                            @click='openSingleDeleteModal(@json(route("admin.products.destroy", $product->id)), @json($product->name), @json($product->code))'
                                            class="p-2 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl transition cursor-pointer"
                                            title="Hapus Produk"
                                        >
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-12 text-center text-slate-400">
                                    <i class="fa-solid fa-box-open text-3xl mb-3"></i>
                                    <p class="font-bold">Tidak ada data produk yang cocok.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- PAGINATION & RINGKASAN JUMLAH DATA -->
        @if ($products->total() > 0)
            <div class="px-5 sm:px-6 py-4 bg-slate-50/70 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-xs text-slate-500 text-center sm:text-left">
                    Menampilkan <span class="font-bold text-slate-800">{{ $products->firstItem() }}</span>–<span class="font-bold text-slate-800">{{ $products->lastItem() }}</span> dari <span class="font-bold text-slate-800">{{ $products->total() }}</span> produk
                </p>

                @if ($products->hasPages())
                    <div class="w-full sm:w-auto flex justify-center">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- MODAL KONFIRMASI SATUAN (HAPUS / UBAH STATUS PRODUK) -->
    <div
        x-show="actionModal.open"
        @keydown.escape.window="if (!actionModal.isSubmitting) actionModal.open = false"
        style="display: none;"
        class="fixed inset-0 z-50 overflow-y-auto"
        role="dialog"
        aria-modal="true"
    >
        <div
            x-show="actionModal.open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="if (!actionModal.isSubmitting) actionModal.open = false"
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"
        ></div>

        <div class="relative min-h-full flex items-center justify-center p-4">
            <div
                x-show="actionModal.open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                class="relative w-full max-w-md bg-white rounded-3xl border border-slate-200/90 shadow-2xl overflow-hidden"
            >
                <div
                    class="h-1.5 w-full"
                    :class="actionModal.type === 'delete' ? 'bg-gradient-to-r from-rose-500 via-red-500 to-amber-500' : 'bg-gradient-to-r from-amber-500 via-sky-500 to-emerald-500'"
                ></div>

                <button
                    type="button"
                    :disabled="actionModal.isSubmitting"
                    @click="actionModal.open = false"
                    class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-700 flex items-center justify-center transition cursor-pointer disabled:opacity-50"
                >
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>

                <div class="p-6 sm:p-7 text-center space-y-4">
                    <div
                        class="w-14 h-14 mx-auto rounded-2xl flex items-center justify-center text-xl ring-8"
                        :class="actionModal.type === 'delete' ? 'bg-rose-100 text-rose-600 ring-rose-50' : 'bg-amber-100 text-amber-600 ring-amber-50'"
                    >
                        <i class="fa-solid" :class="actionModal.type === 'delete' ? 'fa-trash-can' : 'fa-power-off'"></i>
                    </div>

                    <div class="space-y-1.5">
                        <span
                            class="inline-block px-2.5 py-0.5 rounded-full border text-[10px] font-black uppercase tracking-wider"
                            :class="actionModal.type === 'delete' ? 'bg-rose-50 border-rose-200 text-rose-600' : 'bg-amber-50 border-amber-200 text-amber-700'"
                            x-text="actionModal.badge"
                        ></span>
                        <h3 class="text-lg font-black text-slate-900" x-text="actionModal.title"></h3>
                        <p class="text-xs text-slate-500 leading-relaxed" x-text="actionModal.message"></p>
                    </div>

                    <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-3 text-left">
                        <span class="font-mono text-[10px] font-bold text-slate-400 block" x-text="actionModal.productCode"></span>
                        <span class="text-xs font-black text-slate-800 block mt-0.5" x-text="actionModal.productName"></span>
                    </div>

                    <form
                        :action="actionModal.url"
                        method="POST"
                        @submit="actionModal.isSubmitting = true"
                        class="flex items-center gap-2.5 pt-2"
                    >
                        @csrf
                        <input type="hidden" name="_method" :value="actionModal.type === 'delete' ? 'DELETE' : 'PATCH'">

                        <button
                            type="button"
                            :disabled="actionModal.isSubmitting"
                            @click="actionModal.open = false"
                            class="flex-1 py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition cursor-pointer disabled:opacity-50"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="actionModal.isSubmitting"
                            class="flex-1 py-2.5 px-4 text-white text-xs font-bold rounded-xl transition shadow-lg flex items-center justify-center gap-2 cursor-pointer disabled:opacity-70 disabled:cursor-wait"
                            :class="actionModal.type === 'delete' ? 'bg-rose-600 hover:bg-rose-700 shadow-rose-600/25' : 'bg-sky-600 hover:bg-sky-700 shadow-sky-600/25'"
                        >
                            <i class="fa-solid" :class="actionModal.isSubmitting ? 'fa-circle-notch fa-spin' : (actionModal.type === 'delete' ? 'fa-trash-can' : 'fa-check')"></i>
                            <span x-text="actionModal.isSubmitting ? 'Memproses...' : actionModal.confirmText"></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI HAPUS MASSAL -->
    <div
        x-show="confirmBulkDelete"
        @keydown.escape.window="if (!isBulkDeleting) confirmBulkDelete = false"
        style="display: none;"
        class="fixed inset-0 z-50 overflow-y-auto"
        role="dialog"
        aria-modal="true"
    >
        <div
            x-show="confirmBulkDelete"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="if (!isBulkDeleting) confirmBulkDelete = false"
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"
        ></div>

        <div class="relative min-h-full flex items-center justify-center p-4">
            <div
                x-show="confirmBulkDelete"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                class="relative w-full max-w-md bg-white rounded-3xl border border-slate-200/90 shadow-2xl overflow-hidden"
            >
                <div class="h-1.5 w-full bg-gradient-to-r from-rose-500 via-red-500 to-amber-500"></div>

                <button
                    type="button"
                    :disabled="isBulkDeleting"
                    @click="confirmBulkDelete = false"
                    class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-700 flex items-center justify-center transition cursor-pointer disabled:opacity-50"
                >
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>

                <div class="p-6 sm:p-7 text-center space-y-4">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-rose-100 text-rose-600 ring-8 ring-rose-50 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-trash-can"></i>
                    </div>

                    <div class="space-y-1.5">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-[10px] font-black uppercase tracking-wider text-rose-600">
                            Konfirmasi Hapus Massal
                        </span>
                        <h3 class="text-lg font-black text-slate-900">
                            Hapus <span x-text="selectedIds.length"></span> Produk Terpilih?
                        </h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Seluruh data produk beserta gambar yang dipilih akan dihapus permanen dari sistem.
                        </p>
                    </div>

                    <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-3 text-left space-y-2">
                        <div class="flex items-center justify-between text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            <span>Daftar Produk Terpilih</span>
                            <span class="text-rose-600" x-text="selectedIds.length + ' Produk'"></span>
                        </div>

                        <div class="flex flex-wrap gap-1.5 max-h-24 overflow-y-auto">
                            <template x-for="(item, idx) in selectedItems.slice(0, 6)" :key="idx">
                                <span class="text-[11px] font-bold text-slate-700 bg-white border border-slate-200 px-2.5 py-1 rounded-lg shadow-2xs">
                                    <span class="font-mono text-sky-600" x-text="item.code"></span> &bull; <span x-text="item.name"></span>
                                </span>
                            </template>

                            <span
                                x-show="selectedItems.length > 6"
                                class="text-[11px] font-bold text-rose-600 bg-rose-50 border border-rose-200 px-2.5 py-1 rounded-lg"
                                x-text="'+' + (selectedItems.length - 6) + ' produk lainnya'"
                            ></span>
                        </div>
                    </div>

                    <form
                        action="{{ route('admin.products.bulk-destroy') }}"
                        method="POST"
                        @submit="isBulkDeleting = true"
                        class="flex items-center gap-2.5 pt-2"
                    >
                        @csrf
                        @method('DELETE')

                        <template x-for="id in selectedIds" :key="id">
                            <input type="hidden" name="ids[]" :value="id">
                        </template>

                        <button
                            type="button"
                            :disabled="isBulkDeleting"
                            @click="confirmBulkDelete = false"
                            class="flex-1 py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition cursor-pointer disabled:opacity-50"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="isBulkDeleting"
                            class="flex-1 py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition shadow-lg shadow-rose-600/25 flex items-center justify-center gap-2 cursor-pointer disabled:opacity-70 disabled:cursor-wait"
                        >
                            <i class="fa-solid" :class="isBulkDeleting ? 'fa-circle-notch fa-spin' : 'fa-trash-can'"></i>
                            <span x-text="isBulkDeleting ? 'Menghapus...' : 'Ya, Hapus Permanen'"></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- POP-UP MODAL NOTIFIKASI SUKSES -->
@if (session('status'))
    <div id="statusModal" onclick="if (event.target === this) closeStatusModal()" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-sm w-full p-6 text-center space-y-4">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center text-2xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="space-y-1">
                <h3 class="text-base font-black text-slate-900">Berhasil!</h3>
                <p class="text-xs sm:text-sm text-slate-600 font-medium leading-relaxed">{{ session('status') }}</p>
            </div>
            <div class="pt-1">
                <button type="button" onclick="closeStatusModal()" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition shadow-md shadow-emerald-600/20 cursor-pointer">
                    Oke, Mengerti
                </button>
            </div>
        </div>
    </div>
@endif

<!-- MODAL TAMBAH PRODUK -->
<div id="createModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-base font-black text-slate-900">Tambah Produk Baru</h3>
            <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-600 text-lg cursor-pointer"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            @csrf
            <input type="hidden" name="form_type" value="create">
            <div>
                <label for="create_code" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Kode Produk</label>
                <input id="create_code" type="text" name="code" required maxlength="255" placeholder="Contoh: SP-SSD-256" value="{{ old('form_type') === 'create' ? old('code') : '' }}" class="w-full text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label for="create_name" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Nama Produk</label>
                <input id="create_name" type="text" name="name" required maxlength="255" placeholder="Nama produk" value="{{ old('form_type') === 'create' ? old('name') : '' }}" class="w-full text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label for="create_description" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Deskripsi &amp; Spesifikasi Produk</label>
                <textarea id="create_description" name="description" rows="3" maxlength="2000" placeholder="Jelaskan spesifikasi, garansi, dan kompatibilitas produk..." class="w-full text-xs font-medium text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">{{ old('form_type') === 'create' ? old('description') : '' }}</textarea>
            </div>
            <div class="sm:col-span-2 flex flex-col items-center text-center">
                <label for="create_image" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Gambar Produk <span class="text-rose-600">*</span></label>
                <input id="create_image" type="file" name="image" required accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="w-full max-w-md text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                <p class="text-[10px] text-slate-500 mt-1">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                <img id="create_image_preview" class="hidden mt-2 w-24 h-24 object-cover rounded-xl border border-slate-200" alt="Pratinjau gambar produk">
            </div>
            <div>
                <label for="create_cost_price" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Harga Modal</label>
                <input id="create_cost_price" type="number" name="cost_price" required min="0" step="0.01" value="{{ old('form_type') === 'create' ? old('cost_price') : '' }}" class="w-full text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label for="create_selling_price" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Harga Jual</label>
                <input id="create_selling_price" type="number" name="selling_price" required min="0" step="0.01" value="{{ old('form_type') === 'create' ? old('selling_price') : '' }}" class="w-full text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label for="create_shopee_url" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Link Produk Shopee (Opsional)</label>
                <input id="create_shopee_url" type="url" name="shopee_url" maxlength="500" placeholder="https://shopee.co.id/nama-produk-i.123456.789012" value="{{ old('form_type') === 'create' ? old('shopee_url') : '' }}" class="w-full text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                <p class="text-[10px] text-slate-500 mt-1">Kosongkan jika produk hanya untuk stok internal bengkel (tidak dijual di Shopee).</p>
            </div>
            <div>
                <label for="create_stock" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Stok</label>
                <input id="create_stock" type="number" name="stock" required min="0" step="1" value="{{ old('form_type') === 'create' ? old('stock', 0) : 0 }}" class="w-full text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label for="create_min_stock" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Batas Stok Minimum</label>
                <input id="create_min_stock" type="number" name="min_stock" required min="0" step="1" value="{{ old('form_type') === 'create' ? old('min_stock', 2) : 2 }}" class="w-full text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div class="sm:col-span-2 pt-2 flex items-center justify-end gap-2">
                <button type="button" onclick="closeCreateModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl transition shadow-md shadow-sky-600/20 cursor-pointer">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT PRODUK -->
<div id="editModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-base font-black text-slate-900">Edit Data Produk</h3>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 text-lg cursor-pointer"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="editForm" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            @csrf
            @method('PUT')
            <input type="hidden" name="form_type" value="edit">
            <input type="hidden" id="edit_product_id" name="product_id" value="{{ old('form_type') === 'edit' ? old('product_id') : '' }}">
            <div>
                <label for="edit_code" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Kode Produk</label>
                <input id="edit_code" type="text" name="code" required maxlength="255" value="{{ old('form_type') === 'edit' ? old('code') : '' }}" class="w-full text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label for="edit_name" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Nama Produk</label>
                <input id="edit_name" type="text" name="name" required maxlength="255" value="{{ old('form_type') === 'edit' ? old('name') : '' }}" class="w-full text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label for="edit_description" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Deskripsi &amp; Spesifikasi Produk</label>
                <textarea id="edit_description" name="description" rows="3" maxlength="2000" placeholder="Jelaskan spesifikasi, garansi, dan kompatibilitas produk..." class="w-full text-xs font-medium text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">{{ old('form_type') === 'edit' ? old('description') : '' }}</textarea>
            </div>
            <div class="sm:col-span-2 flex flex-col items-center text-center">
                <label for="edit_image" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Gambar Produk</label>
                <img id="edit_image_preview" class="hidden mb-2 w-24 h-24 object-cover rounded-xl border border-slate-200" alt="Gambar produk saat ini">
                <div id="edit_no_image" class="hidden mb-2 w-24 h-24 rounded-xl border border-slate-200 bg-slate-50 text-slate-400 items-center justify-center">
                    <i class="fa-solid fa-image"></i>
                </div>
                <input id="edit_image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="w-full max-w-md text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                <p id="edit_image_help" class="text-[10px] text-slate-500 mt-1">Kosongkan jika ingin tetap menggunakan gambar saat ini. Format JPG, PNG, atau WEBP; maksimal 2 MB.</p>
            </div>
            <div>
                <label for="edit_cost_price" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Harga Modal</label>
                <input id="edit_cost_price" type="number" name="cost_price" required min="0" step="0.01" value="{{ old('form_type') === 'edit' ? old('cost_price') : '' }}" class="w-full text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label for="edit_selling_price" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Harga Jual</label>
                <input id="edit_selling_price" type="number" name="selling_price" required min="0" step="0.01" value="{{ old('form_type') === 'edit' ? old('selling_price') : '' }}" class="w-full text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label for="edit_shopee_url" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Link Produk Shopee (Opsional)</label>
                <input id="edit_shopee_url" type="url" name="shopee_url" maxlength="500" placeholder="https://shopee.co.id/nama-produk-i.123456.789012" value="{{ old('form_type') === 'edit' ? old('shopee_url') : '' }}" class="w-full text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                <p class="text-[10px] text-slate-500 mt-1">Kosongkan jika produk hanya untuk stok internal bengkel.</p>
            </div>
            <div>
                <label for="edit_stock" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Stok</label>
                <input id="edit_stock" type="number" name="stock" required min="0" step="1" value="{{ old('form_type') === 'edit' ? old('stock') : '' }}" class="w-full text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div>
                <label for="edit_min_stock" class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Batas Stok Minimum</label>
                <input id="edit_min_stock" type="number" name="min_stock" required min="0" step="1" value="{{ old('form_type') === 'edit' ? old('min_stock') : '' }}" class="w-full text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>
            <div class="sm:col-span-2 pt-2 flex items-center justify-end gap-2">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl transition shadow-md shadow-sky-600/20 cursor-pointer">Update Produk</button>
            </div>
        </form>
    </div>
</div>

<script>
    const publicStorageUrl = {{ Js::from(rtrim(asset('storage'), '/')) }};
    let editImageUrl = null;

    function closeStatusModal() {
        const statusModal = document.getElementById('statusModal');
        if (statusModal) {
            statusModal.remove();
        }
    }

    function openCreateModal() {
        document.getElementById('createModal').classList.remove('hidden');
    }

    function closeCreateModal() {
        document.getElementById('createModal').classList.add('hidden');
    }

    function openEditModal(product) {
        document.getElementById('edit_code').value = product.code;
        document.getElementById('edit_name').value = product.name;
        document.getElementById('edit_description').value = product.description ?? '';
        document.getElementById('edit_cost_price').value = product.cost_price;
        document.getElementById('edit_selling_price').value = product.selling_price;
        document.getElementById('edit_shopee_url').value = product.shopee_url ?? '';
        document.getElementById('edit_stock').value = product.stock;
        document.getElementById('edit_min_stock').value = product.min_stock;
        document.getElementById('edit_product_id').value = product.id;
        document.getElementById('edit_image').value = '';
        document.getElementById('editForm').action = `{{ url('/admin/products') }}/${product.id}`;

        const cleanPath = product.image_path ? String(product.image_path).replace(/^\/+/, '') : null;
        setEditImagePreview(cleanPath ? `${publicStorageUrl}/${cleanPath}` : null);
        document.getElementById('editModal').classList.remove('hidden');
    }

    function setEditImagePreview(imageUrl) {
        const preview = document.getElementById('edit_image_preview');
        const noImage = document.getElementById('edit_no_image');
        const imageInput = document.getElementById('edit_image');
        const imageHelp = document.getElementById('edit_image_help');

        editImageUrl = imageUrl;
        imageInput.required = !imageUrl;
        preview.classList.toggle('hidden', !imageUrl);
        noImage.classList.toggle('hidden', Boolean(imageUrl));
        noImage.classList.toggle('flex', !imageUrl);
        imageHelp.textContent = imageUrl
            ? 'Kosongkan jika ingin tetap menggunakan gambar saat ini. Format JPG, PNG, atau WEBP; maksimal 2 MB.'
            : 'Gambar wajib diunggah untuk produk yang belum memiliki gambar. Format JPG, PNG, atau WEBP; maksimal 2 MB.';

        if (imageUrl) {
            preview.src = imageUrl;
        } else {
            preview.removeAttribute('src');
        }
    }

    function readPreviewFile(file, onSuccess, onReset) {
        if (!file) {
            onReset();
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran gambar maksimal 2 MB.');
            onReset();
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => onSuccess(e.target.result);
        reader.onerror = () => onReset();
        reader.readAsDataURL(file);
    }

    document.getElementById('create_image').addEventListener('change', (event) => {
        const input = event.target;
        const preview = document.getElementById('create_image_preview');

        readPreviewFile(
            input.files[0],
            (dataUrl) => {
                preview.src = dataUrl;
                preview.classList.remove('hidden');
            },
            () => {
                input.value = '';
                preview.classList.add('hidden');
                preview.removeAttribute('src');
            }
        );
    });

    document.getElementById('edit_image').addEventListener('change', (event) => {
        const input = event.target;
        const preview = document.getElementById('edit_image_preview');
        const noImage = document.getElementById('edit_no_image');
        const imageHelp = document.getElementById('edit_image_help');

        readPreviewFile(
            input.files[0],
            (dataUrl) => {
                preview.src = dataUrl;
                preview.classList.remove('hidden');
                noImage.classList.add('hidden');
                noImage.classList.remove('flex');
                imageHelp.textContent = 'Pratinjau gambar baru. Gambar ini akan menggantikan gambar produk saat disimpan.';
            },
            () => {
                input.value = '';
                setEditImagePreview(editImageUrl);
            }
        );
    });

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeStatusModal();
            closeCreateModal();
            closeEditModal();
        }
    });

    @if (old('form_type') === 'create')
        openCreateModal();
    @elseif (old('form_type') === 'edit' && old('product_id'))
        setEditImagePreview({{ Js::from($editingProduct?->image_path ? asset('storage/' . ltrim($editingProduct->image_path, '/')) : null) }});
        document.getElementById('editForm').action = `{{ url('/admin/products') }}/{{ old('product_id') }}`;
        document.getElementById('editModal').classList.remove('hidden');
    @endif
</script>
@endsection