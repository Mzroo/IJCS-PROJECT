@extends('layouts.admin')

@section('title', 'Daftar Antrean Servis')

@section('content')
@php
    $pageIds = $services->pluck('id')->map(fn ($id) => (string) $id)->values();
    $pageTickets = $services->mapWithKeys(fn ($s) => [(string) $s->id => $s->ticket_number]);

    $statusClasses = [
        'received'         => 'bg-sky-50 text-sky-700 border-sky-200',
        'diagnosing'       => 'bg-amber-50 text-amber-700 border-amber-200',
        'waiting_approval' => 'bg-purple-50 text-purple-700 border-purple-200',
        'in_progress'      => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'waiting_parts'    => 'bg-orange-50 text-orange-700 border-orange-200',
        'completed'        => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'ready_for_pickup' => 'bg-teal-50 text-teal-700 border-teal-200',
        'picked_up'        => 'bg-slate-100 text-slate-700 border-slate-200',
        'cancelled'        => 'bg-rose-50 text-rose-700 border-rose-200',
    ];

    $statusLabels = [
        'received'         => 'Diterima',
        'diagnosing'       => 'Diagnosa',
        'waiting_approval' => 'Persetujuan',
        'in_progress'      => 'Pengerjaan',
        'waiting_parts'    => 'Tunggu Part',
        'completed'        => 'Selesai',
        'ready_for_pickup' => 'Siap Ambil',
        'picked_up'        => 'Sudah Ambil',
        'cancelled'        => 'Batal',
    ];

    $formatWaUrl = function ($service) use ($statusLabels) {
        $rawPhone = preg_replace('/[^0-9]/', '', $service->customer->phone ?? '');
        if (!$rawPhone) {
            return null;
        }
        if (str_starts_with($rawPhone, '0')) {
            $rawPhone = '62' . substr($rawPhone, 1);
        } elseif (!str_starts_with($rawPhone, '62')) {
            $rawPhone = '62' . $rawPhone;
        }

        $statusText = $statusLabels[$service->status] ?? str_replace('_', ' ', $service->status);
        $trackUrl = $service->tracking_token ? route('public.track', $service->tracking_token) : route('public.home');

        $message = "Halo Kak {$service->customer->name}, unit *{$service->device_name}* dengan nomor tiket *{$service->ticket_number}* di Indra Jaya Computer Service saat ini berstatus: *{$statusText}*.\n\n";
        if ($service->total_amount > 0 && $service->payment_status !== 'paid') {
            $message .= 'Total biaya: *Rp ' . number_format((float) $service->total_amount, 0, ',', '.') . "*\n";
        }
        $message .= "Cek progres live: {$trackUrl}";

        return 'https://wa.me/' . $rawPhone . '?text=' . rawurlencode($message);
    };
@endphp

<div
    x-data="{
        selectedIds: [],
        allIds: @js($pageIds),
        ticketMap: @js($pageTickets),
        confirmBulkDelete: false,
        isDeleting: false,
        copiedTicket: null,
        get isAllSelected() {
            return this.allIds.length > 0 && this.allIds.every(id => this.selectedIds.includes(id));
        },
        get selectedTicketNumbers() {
            return this.selectedIds.map(id => this.ticketMap[id]).filter(Boolean);
        },
        toggleAll() {
            if (this.isAllSelected) {
                this.selectedIds = [];
            } else {
                this.selectedIds = [...this.allIds];
            }
        },
        copyTicket(ticketNo) {
            navigator.clipboard?.writeText(ticketNo);
            this.copiedTicket = ticketNo;
            setTimeout(() => {
                if (this.copiedTicket === ticketNo) this.copiedTicket = null;
            }, 1500);
        }
    }"
    class="space-y-5 sm:space-y-6"
>

    <!-- HEADER PAGE -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900">Daftar Antrean Servis</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola seluruh unit perbaikan komputer dan laptop pelanggan</p>
        </div>
        <a href="{{ route('services.create') }}" class="inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white px-5 py-3 rounded-2xl text-xs font-bold shadow-lg shadow-sky-600/20 transition shrink-0">
            <i class="fa-solid fa-plus"></i>
            <span>Terima Unit Baru</span>
        </a>
    </div>

    <!-- ALERT FLASH MESSAGE -->
    @if (session('status'))
        <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-2xl font-semibold flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-sm"></i>
                <span>{{ session('status') }}</span>
            </div>
        </div>
    @endif

    <!-- FILTER TAB + COUNTER & FORM PENCARIAN + FILTER DROPDOWN -->
    <div class="bg-white p-3.5 sm:p-4 rounded-3xl border border-slate-200/80 shadow-xs space-y-3.5">
        <!-- BARIS 1: TAB NAVIGATION DENGAN COUNTER ANGKA -->
        <div class="flex items-center gap-1.5 bg-slate-100 p-1.5 rounded-2xl text-xs font-bold overflow-x-auto">
            <a href="{{ route('services.index', ['tab' => 'active', 'search' => request('search')]) }}" class="px-3.5 sm:px-4 py-2 rounded-xl transition flex items-center gap-2 whitespace-nowrap {{ $tab === 'active' ? 'bg-white text-sky-600 shadow-xs' : 'text-slate-500 hover:text-slate-900' }}">
                <i class="fa-solid fa-spinner text-[11px]"></i>
                <span>Sedang Diproses</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $tab === 'active' ? 'bg-sky-100 text-sky-700' : 'bg-slate-200/80 text-slate-600' }}">{{ $counts['active'] ?? 0 }}</span>
            </a>
            <a href="{{ route('services.index', ['tab' => 'completed', 'search' => request('search')]) }}" class="px-3.5 sm:px-4 py-2 rounded-xl transition flex items-center gap-2 whitespace-nowrap {{ $tab === 'completed' ? 'bg-white text-emerald-600 shadow-xs' : 'text-slate-500 hover:text-slate-900' }}">
                <i class="fa-solid fa-circle-check text-[11px]"></i>
                <span>Selesai &amp; Diambil</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $tab === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200/80 text-slate-600' }}">{{ $counts['completed'] ?? 0 }}</span>
            </a>
            <a href="{{ route('services.index', ['tab' => 'all', 'search' => request('search')]) }}" class="px-3.5 sm:px-4 py-2 rounded-xl transition flex items-center gap-2 whitespace-nowrap {{ $tab === 'all' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-900' }}">
                <i class="fa-solid fa-layer-group text-[11px]"></i>
                <span>Semua Tiket</span>
                <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $tab === 'all' ? 'bg-slate-200 text-slate-800' : 'bg-slate-200/80 text-slate-600' }}">{{ $counts['all'] ?? 0 }}</span>
            </a>
        </div>

        <!-- BARIS 2: SEARCH + FILTER STATUS + FILTER TEKNISI -->
        <form action="{{ route('services.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
            <input type="hidden" name="tab" value="{{ $tab }}">

            <div class="sm:col-span-5 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari No. Tiket, Pelanggan, No. HP, Perangkat..."
                    class="w-full pl-9 pr-8 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-sky-500"
                >
                @if ($search)
                    <a href="{{ route('services.index', ['tab' => $tab, 'status' => $statusFilter, 'technician_id' => $technicianFilter]) }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
            </div>

            <div class="sm:col-span-3">
                <select name="status" onchange="this.form.submit()" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500 cursor-pointer">
                    <option value="">Semua Status</option>
                    @foreach ($statusLabels as $key => $label)
                        <option value="{{ $key }}" @selected($statusFilter === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-3">
                <select name="technician_id" onchange="this.form.submit()" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500 cursor-pointer">
                    <option value="">Semua Teknisi</option>
                    <option value="unassigned" @selected($technicianFilter === 'unassigned')>Belum Ditentukan</option>
                    @foreach ($technicians as $tech)
                        <option value="{{ $tech->id }}" @selected((string) $technicianFilter === (string) $tech->id)>{{ $tech->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-1 flex gap-2">
                <button type="submit" class="flex-1 py-2.5 px-3 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition cursor-pointer" title="Terapkan Filter">
                    <i class="fa-solid fa-filter"></i>
                </button>
                @if ($search || $statusFilter || $technicianFilter)
                    <a href="{{ route('services.index', ['tab' => $tab]) }}" class="py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold flex items-center justify-center transition" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- ACTION BAR HAPUS MASSAL -->
    @if (in_array(auth()->user()->role ?? '', ['admin', 'owner']))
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
                <span>tiket servis dipilih</span>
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
    @endif

    <!-- KONTAINER DATA (MOBILE CARD VIEW + DESKTOP TABLE VIEW) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">

        <!-- BAR PILIH SEMUA KHUSUS MOBILE -->
        @if ($services->count() > 0 && in_array(auth()->user()->role ?? '', ['admin', 'owner']))
            <div class="md:hidden px-4 py-3 bg-slate-50/90 border-b border-slate-200/80 flex items-center justify-between">
                <label class="inline-flex items-center gap-2.5 text-xs font-bold text-slate-700 cursor-pointer select-none">
                    <input
                        type="checkbox"
                        :checked="isAllSelected"
                        @change="toggleAll()"
                        class="w-4 h-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500 cursor-pointer"
                    >
                    <span>Pilih Semua di Halaman Ini ({{ $services->count() }})</span>
                </label>
                <span class="text-[11px] font-semibold text-slate-400">
                    Hal. {{ $services->currentPage() }}/{{ $services->lastPage() }}
                </span>
            </div>
        @endif

        <!-- 1. TAMPILAN MOBILE: CARD LIST RESPONSIVE -->
        <div class="md:hidden divide-y divide-slate-100">
            @forelse ($services as $service)
                @php
                    $sid = (string) $service->getKey();
                    $waUrl = $formatWaUrl($service);
                @endphp
                <div
                    :class="selectedIds.includes('{{ $sid }}') ? 'bg-sky-50/50' : 'bg-white'"
                    class="p-4 space-y-3 transition-colors"
                >
                    <!-- Baris Atas: Checkbox + No Tiket + Status -->
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            @if (in_array(auth()->user()->role ?? '', ['admin', 'owner']))
                                <input
                                    type="checkbox"
                                    value="{{ $sid }}"
                                    x-model="selectedIds"
                                    class="w-4 h-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500 cursor-pointer shrink-0"
                                >
                            @endif
                            <div>
                                <button
                                    type="button"
                                    @click="copyTicket('{{ $service->ticket_number }}')"
                                    class="font-mono font-black text-xs text-sky-600 bg-sky-50 px-2.5 py-1 rounded-lg border border-sky-100 inline-flex items-center gap-1.5 cursor-pointer"
                                    title="Klik untuk salin nomor tiket"
                                >
                                    <span>{{ $service->ticket_number }}</span>
                                    <i class="fa-regular text-[10px]" :class="copiedTicket === '{{ $service->ticket_number }}' ? 'fa-circle-check text-emerald-600' : 'fa-copy text-sky-400'"></i>
                                </button>
                                <div class="text-[10px] text-slate-400 mt-1">
                                    {{ $service->created_at->format('d M Y, H:i') }}
                                </div>
                            </div>
                        </div>

                        <div class="text-right space-y-1 shrink-0">
                            <span class="block px-2.5 py-0.5 rounded-full border text-[10px] font-black uppercase tracking-wider {{ $statusClasses[$service->status] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $statusLabels[$service->status] ?? str_replace('_', ' ', $service->status) }}
                            </span>
                            @if ($service->payment_status === 'paid')
                                <span class="inline-block px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[9px] font-black uppercase">LUNAS</span>
                            @else
                                <span class="inline-block px-2 py-0.5 rounded bg-rose-50 text-rose-600 border border-rose-200/80 text-[9px] font-black uppercase">BELUM</span>
                            @endif
                        </div>
                    </div>

                    <!-- Baris Tengah: Info Pelanggan, Perangkat & Biaya -->
                    <div class="bg-slate-50/80 rounded-2xl p-3 border border-slate-100 space-y-1.5 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-slate-900 truncate">{{ $service->customer->name }}</span>
                            <span class="text-[11px] font-mono text-slate-500 shrink-0">{{ $service->customer->phone }}</span>
                        </div>
                        <div class="font-bold text-slate-800">{{ $service->device_name }}</div>
                        <p class="text-[11px] text-slate-500 line-clamp-2">{{ $service->complaint }}</p>
                        @if ($service->total_amount > 0)
                            <div class="pt-1.5 mt-1 border-t border-slate-200/70 flex items-center justify-between text-[11px]">
                                <span class="text-slate-400 font-semibold">Total Biaya</span>
                                <span class="font-mono font-black text-slate-900">Rp {{ number_format((float) $service->total_amount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Baris Bawah: Teknisi & Tombol Aksi (Termasuk WA) -->
                    <div class="flex items-center justify-between gap-2 pt-0.5">
                        <div class="text-[11px]">
                            @if ($service->technician)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold">
                                    <i class="fa-solid fa-user-gear text-[10px] text-slate-500"></i>
                                    {{ $service->technician->name }}
                                </span>
                            @else
                                <span class="text-amber-600 font-semibold bg-amber-50 px-2.5 py-1 rounded-lg border border-amber-100">
                                    Belum Ditentukan
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center gap-1.5">
                            @if ($waUrl)
                                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="p-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-600 rounded-xl transition" title="Chat WhatsApp Pelanggan">
                                    <i class="fa-brands fa-whatsapp text-sm"></i>
                                </a>
                            @endif

                            <a href="{{ route('services.show', $service->getKey()) }}" class="px-3 py-1.5 bg-sky-50 hover:bg-sky-100 text-sky-700 rounded-xl text-[11px] font-bold transition inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-eye text-[10px]"></i>
                                <span>Detail</span>
                            </a>

                            @if (in_array(auth()->user()->role ?? '', ['admin', 'owner']))
                                @if ($service->payment_status === 'paid')
                                    <a href="{{ route('services.print-invoice', $service->getKey()) }}" target="_blank" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl transition" title="Cetak Invoice Lunas">
                                        <i class="fa-solid fa-file-invoice-dollar text-xs"></i>
                                    </a>
                                @else
                                    <a href="{{ route('services.print-receipt', $service->getKey()) }}" target="_blank" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl transition" title="Cetak Nota Terima">
                                        <i class="fa-solid fa-print text-xs"></i>
                                    </a>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 px-4">
                    <div class="w-14 h-14 bg-slate-50 text-slate-300 rounded-2xl flex items-center justify-center mx-auto mb-3 text-xl">
                        <i class="fa-solid fa-inbox"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700">Tidak Ada Data Unit Servis</h3>
                    <p class="text-xs text-slate-400 mt-1">Coba ubah filter pencarian atau tab status.</p>
                </div>
            @endforelse
        </div>

        <!-- 2. TAMPILAN DESKTOP: TABEL LENGKAP -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[10px] font-black text-slate-400 uppercase tracking-wider">
                        @if (in_array(auth()->user()->role ?? '', ['admin', 'owner']))
                            <th class="py-4 pl-6 pr-2 w-10">
                                <input
                                    type="checkbox"
                                    :checked="isAllSelected"
                                    @change="toggleAll()"
                                    class="w-4 h-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500 cursor-pointer"
                                    title="Pilih Semua"
                                >
                            </th>
                        @endif
                        <th class="py-4 px-5">No. Tiket</th>
                        <th class="py-4 px-5">Pelanggan</th>
                        <th class="py-4 px-5">Perangkat</th>
                        <th class="py-4 px-5">Teknisi</th>
                        <th class="py-4 px-5">Status &amp; Biaya</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                    @forelse ($services as $service)
                        @php
                            $sid = (string) $service->getKey();
                            $waUrl = $formatWaUrl($service);
                        @endphp
                        <tr
                            :class="selectedIds.includes('{{ $sid }}') ? 'bg-sky-50/60' : 'hover:bg-slate-50/50'"
                            class="transition"
                        >
                            @if (in_array(auth()->user()->role ?? '', ['admin', 'owner']))
                                <td class="py-4 pl-6 pr-2">
                                    <input
                                        type="checkbox"
                                        value="{{ $sid }}"
                                        x-model="selectedIds"
                                        class="w-4 h-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500 cursor-pointer"
                                    >
                                </td>
                            @endif

                            <!-- NO TIKET (KLIK UNTUK COPY) & TANGGAL -->
                            <td class="py-4 px-5">
                                <button
                                    type="button"
                                    @click="copyTicket('{{ $service->ticket_number }}')"
                                    class="font-mono font-black text-sky-600 bg-sky-50 hover:bg-sky-100 px-2.5 py-1 rounded-lg border border-sky-100 inline-flex items-center gap-1.5 transition cursor-pointer"
                                    title="Klik untuk salin nomor tiket"
                                >
                                    <span>{{ $service->ticket_number }}</span>
                                    <i class="fa-regular text-[10px]" :class="copiedTicket === '{{ $service->ticket_number }}' ? 'fa-circle-check text-emerald-600' : 'fa-copy text-sky-400'"></i>
                                </button>
                                <div class="text-[10px] text-slate-400 mt-1">
                                    {{ $service->created_at->format('d M Y, H:i') }}
                                </div>
                            </td>

                            <!-- NAMA & NO HP PELANGGAN -->
                            <td class="py-4 px-5">
                                <div class="font-bold text-slate-900">{{ $service->customer->name }}</div>
                                <div class="text-[11px] font-mono text-slate-400">{{ $service->customer->phone }}</div>
                            </td>

                            <!-- NAMA PERANGKAT & KELUHAN -->
                            <td class="py-4 px-5">
                                <div class="font-bold text-slate-800">{{ $service->device_name }}</div>
                                <div class="text-[11px] text-slate-400 truncate max-w-xs">{{ $service->complaint }}</div>
                            </td>

                            <!-- TEKNISI -->
                            <td class="py-4 px-5">
                                @if ($service->technician)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold whitespace-nowrap">
                                        <i class="fa-solid fa-user-gear text-[10px]"></i>
                                        {{ $service->technician->name }}
                                    </span>
                                @else
                                    <span class="text-amber-600 font-semibold bg-amber-50 px-2.5 py-1 rounded-lg border border-amber-100 whitespace-nowrap">
                                        Belum Ditentukan
                                    </span>
                                @endif
                            </td>

                            <!-- STATUS PENGERJAAN + STATUS BAYAR & NOMINAL -->
                            <td class="py-4 px-5 space-y-1.5">
                                <span class="inline-block px-3 py-0.5 rounded-full border text-[10px] font-black uppercase tracking-wider {{ $statusClasses[$service->status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ $statusLabels[$service->status] ?? str_replace('_', ' ', $service->status) }}
                                </span>
                                <div class="flex items-center gap-1.5 text-[10px]">
                                    @if ($service->payment_status === 'paid')
                                        <span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 font-black uppercase">LUNAS</span>
                                    @else
                                        <span class="px-1.5 py-0.5 rounded bg-rose-50 text-rose-600 border border-rose-200/80 font-black uppercase">BELUM</span>
                                    @endif

                                    @if ($service->total_amount > 0)
                                        <span class="font-mono font-bold text-slate-700">Rp {{ number_format((float) $service->total_amount, 0, ',', '.') }}</span>
                                    @endif
                                </div>
                            </td>

                            <!-- TOMBOL AKSI (WA, DETAIL, PRINT) -->
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if ($waUrl)
                                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition" title="Kirim Status via WhatsApp">
                                            <i class="fa-brands fa-whatsapp text-sm"></i>
                                        </a>
                                    @endif

                                    <a href="{{ route('services.show', $service->getKey()) }}" class="p-2 text-slate-500 hover:text-sky-600 hover:bg-sky-50 rounded-lg transition" title="Lihat Detail">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    @if (in_array(auth()->user()->role ?? '', ['admin', 'owner']))
                                        @if ($service->payment_status === 'paid')
                                            <a href="{{ route('services.print-invoice', $service->getKey()) }}" target="_blank" class="p-2 text-slate-500 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition" title="Cetak Invoice Lunas">
                                                <i class="fa-solid fa-file-invoice-dollar"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('services.print-receipt', $service->getKey()) }}" target="_blank" class="p-2 text-slate-500 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition" title="Cetak Nota Tanda Terima">
                                                <i class="fa-solid fa-print"></i>
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12">
                                <div class="w-16 h-16 bg-slate-50 text-slate-300 rounded-2xl flex items-center justify-center mx-auto mb-3 text-2xl">
                                    <i class="fa-solid fa-inbox"></i>
                                </div>
                                <h3 class="text-sm font-bold text-slate-700">Tidak Ada Data Unit Servis</h3>
                                <p class="text-xs text-slate-400 mt-1">Coba ubah filter pencarian atau tab status.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINASI RESPONSIVE -->
        @if ($services->total() > 0)
            <div class="px-4 sm:px-6 py-4 bg-slate-50/70 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-xs text-slate-500 text-center sm:text-left">
                    Menampilkan <span class="font-bold text-slate-800">{{ $services->firstItem() }}</span>–<span class="font-bold text-slate-800">{{ $services->lastItem() }}</span> dari <span class="font-bold text-slate-800">{{ $services->total() }}</span> tiket servis
                </p>

                @if ($services->hasPages())
                    <div class="w-full sm:w-auto flex justify-center">
                        {{ $services->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- MODAL KONFIRMASI HAPUS MASSAL (VERSI MODERN) -->
    @if (in_array(auth()->user()->role ?? '', ['admin', 'owner']))
        <div
            x-show="confirmBulkDelete"
            @keydown.escape.window="if (!isDeleting) confirmBulkDelete = false"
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
                @click="if (!isDeleting) confirmBulkDelete = false"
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
                        :disabled="isDeleting"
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
                                Konfirmasi Hapus Permanen
                            </span>
                            <h3 class="text-lg font-black text-slate-900">
                                Hapus <span x-text="selectedIds.length"></span> Tiket Servis?
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed">
                                Seluruh data unit, riwayat status pengerjaan, dan rincian sparepart pada tiket berikut akan dihapus permanen.
                            </p>
                        </div>

                        <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-3 text-left space-y-2">
                            <div class="flex items-center justify-between text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                <span>Daftar Tiket Terpilih</span>
                                <span class="text-rose-600" x-text="selectedIds.length + ' Unit'"></span>
                            </div>

                            <div class="flex flex-wrap gap-1.5 max-h-24 overflow-y-auto">
                                <template x-for="ticketNo in selectedTicketNumbers.slice(0, 6)" :key="ticketNo">
                                    <span class="font-mono text-[11px] font-bold text-slate-700 bg-white border border-slate-200 px-2.5 py-1 rounded-lg shadow-2xs" x-text="ticketNo"></span>
                                </template>

                                <span
                                    x-show="selectedTicketNumbers.length > 6"
                                    class="text-[11px] font-bold text-rose-600 bg-rose-50 border border-rose-200 px-2.5 py-1 rounded-lg"
                                    x-text="'+' + (selectedTicketNumbers.length - 6) + ' tiket lainnya'"
                                ></span>
                            </div>
                        </div>

                        <form
                            action="{{ route('services.bulk-destroy') }}"
                            method="POST"
                            @submit="isDeleting = true"
                            class="flex items-center gap-2.5 pt-2"
                        >
                            @csrf
                            @method('DELETE')

                            <template x-for="id in selectedIds" :key="id">
                                <input type="hidden" name="ids[]" :value="id">
                            </template>

                            <button
                                type="button"
                                :disabled="isDeleting"
                                @click="confirmBulkDelete = false"
                                class="flex-1 py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition cursor-pointer disabled:opacity-50"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="isDeleting"
                                class="flex-1 py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition shadow-lg shadow-rose-600/25 flex items-center justify-center gap-2 cursor-pointer disabled:opacity-70 disabled:cursor-wait"
                            >
                                <i class="fa-solid" :class="isDeleting ? 'fa-circle-notch fa-spin' : 'fa-trash-can'"></i>
                                <span x-text="isDeleting ? 'Menghapus...' : 'Ya, Hapus Permanen'"></span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection