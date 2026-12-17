@extends('layouts.admin')

@section('title', 'Laporan Keuangan & Servis')

@section('content')
<div class="space-y-6">

    <!-- HEADER & FILTER TANGGAL -->
    <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Laporan Keuangan &amp; Servis</h1>
                <p class="text-xs text-slate-500 mt-0.5">Rekapitulasi pendapatan operasional bengkel dan statistik pengerjaan teknisi.</p>
            </div>

            <!-- PRESET TANGGAL CEPAT -->
            <div class="flex flex-wrap items-center gap-1.5 bg-slate-100 p-1.5 rounded-2xl text-xs font-bold">
                <a href="{{ route('admin.reports.index', ['start_date' => now()->toDateString(), 'end_date' => now()->toDateString(), 'payment_status' => $paymentStatus ?? 'all']) }}"
                   class="px-3 py-1.5 rounded-xl transition {{ $startDate === now()->toDateString() && $endDate === now()->toDateString() ? 'bg-white text-sky-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    Hari Ini
                </a>
                <a href="{{ route('admin.reports.index', ['start_date' => now()->subDays(6)->toDateString(), 'end_date' => now()->toDateString(), 'payment_status' => $paymentStatus ?? 'all']) }}"
                   class="px-3 py-1.5 rounded-xl transition {{ $startDate === now()->subDays(6)->toDateString() && $endDate === now()->toDateString() ? 'bg-white text-sky-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    7 Hari Terakhir
                </a>
                <a href="{{ route('admin.reports.index', ['start_date' => now()->startOfMonth()->toDateString(), 'end_date' => now()->toDateString(), 'payment_status' => $paymentStatus ?? 'all']) }}"
                   class="px-3 py-1.5 rounded-xl transition {{ $startDate === now()->startOfMonth()->toDateString() && $endDate === now()->toDateString() ? 'bg-white text-sky-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                    Bulan Ini
                </a>
            </div>
        </div>

        <!-- FORM FILTER TANGGAL, STATUS BAYAR & CETAK -->
        <form action="{{ route('admin.reports.index') }}" method="GET" class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <input type="date" name="start_date" value="{{ $startDate }}" class="text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                <span class="text-xs font-bold text-slate-400">s/d</span>
                <input type="date" name="end_date" value="{{ $endDate }}" class="text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">

                <select name="payment_status" class="text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl p-2.5 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    <option value="all" {{ ($paymentStatus ?? 'all') === 'all' ? 'selected' : '' }}>Semua Status Bayar</option>
                    <option value="paid" {{ ($paymentStatus ?? '') === 'paid' ? 'selected' : '' }}>Hanya Lunas</option>
                    <option value="unpaid" {{ ($paymentStatus ?? '') === 'unpaid' ? 'selected' : '' }}>Belum Bayar (Piutang)</option>
                </select>

                <button type="submit" class="px-4 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl transition shadow-md shadow-sky-600/20 flex items-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-filter"></i>
                    <span>Terapkan</span>
                </button>
            </div>

            <!-- TOMBOL CETAK LAPORAN -->
            <a href="{{ route('admin.reports.print', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition shadow-md shadow-slate-800/20 flex items-center gap-1.5">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Laporan PDF</span>
            </a>
        </form>
    </div>

    <!-- SUMMARY RINGKASAN BIAYA (5 KARTU RESPONSIVE) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-bold text-slate-400 uppercase block">Total Tiket Masuk</span>
            <span class="text-2xl font-black text-slate-900 mt-1 block">{{ number_format($totalTickets) }} Unit</span>
            <span class="text-[10px] text-slate-500 font-medium">Lunas &amp; Selesai: {{ number_format($completedCount) }}</span>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-bold text-slate-400 uppercase block">Total Jasa Servis</span>
            <span class="text-lg sm:text-xl font-black text-sky-600 mt-1 block">Rp {{ number_format($totalServiceFee, 0, ',', '.') }}</span>
            <span class="text-[10px] text-slate-500 font-medium">Pendapatan Jasa Murni</span>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-bold text-slate-400 uppercase block">Sparepart Servis</span>
            <span class="text-lg sm:text-xl font-black text-indigo-600 mt-1 block">Rp {{ number_format($totalSparepart, 0, ',', '.') }}</span>
            <span class="text-[10px] text-slate-500 font-medium">Komponen Terpasang</span>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-amber-200/80 shadow-xs">
            <span class="text-[11px] font-bold text-amber-600 uppercase block">Tagihan Belum Bayar</span>
            <span class="text-lg sm:text-xl font-black text-amber-600 mt-1 block">Rp {{ number_format($unpaidAmount ?? 0, 0, ',', '.') }}</span>
            <span class="text-[10px] text-slate-500 font-medium">Unit Proses / Siap Ambil</span>
        </div>

        <div class="bg-slate-900 p-5 rounded-3xl text-white shadow-xl shadow-slate-900/10 sm:col-span-2 lg:col-span-1">
            <span class="text-[11px] font-bold text-slate-400 uppercase block">TOTAL OMSET LUNAS</span>
            <span class="text-lg sm:text-xl font-black text-emerald-400 mt-1 block">Rp {{ number_format($totalOmset, 0, ',', '.') }}</span>
            <span class="text-[10px] text-slate-400 font-medium">Kas Masuk Bengkel</span>
        </div>
    </div>

    <!-- REKAP KINERJA TEKNISI (KHUSUS OWNER) -->
    @if (isset($technicianStats) && $technicianStats->count() > 0)
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-black text-slate-900">Ringkasan Produktivitas Teknisi</h2>
                    <p class="text-[11px] text-slate-500">Berdasarkan tiket servis yang sudah lunas pada periode terpilih</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach ($technicianStats as $tech)
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-slate-900">{{ $tech->name }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">{{ $tech->finished_count ?? 0 }} unit selesai</p>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Jasa</span>
                            <span class="font-mono text-xs font-black text-sky-600">
                                Rp {{ number_format($tech->total_service_generated ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- TABEL DATA LAPORAN -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">

        <!-- TAMPILAN MOBILE: KARTU TRANSAKSI (< MD) -->
        <div class="md:hidden divide-y divide-slate-100">
            @forelse ($services as $service)
                <div class="p-4 space-y-2.5 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <span class="font-mono font-bold text-sky-600">{{ $service->ticket_number }}</span>
                            <span class="text-[10px] text-slate-400 ml-1.5">{{ $service->created_at->format('d/m/Y') }}</span>
                        </div>
                        @if ($service->payment_status === 'paid')
                            <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-black rounded-lg uppercase">LUNAS</span>
                        @else
                            <span class="px-2 py-0.5 bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-black rounded-lg uppercase">BELUM BAYAR</span>
                        @endif
                    </div>

                    <div>
                        <p class="font-bold text-slate-900">{{ $service->customer->name }}</p>
                        <p class="text-[11px] text-slate-500">{{ $service->device_name }} &bull; Teknisi: {{ $service->technician->name ?? '-' }}</p>
                    </div>

                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500">
                            Jasa: <strong class="text-slate-700">Rp {{ number_format($service->service_fee ?? 0, 0, ',', '.') }}</strong> |
                            Part: <strong class="text-slate-700">Rp {{ number_format($service->sparepart_fee ?? 0, 0, ',', '.') }}</strong>
                        </span>
                        <span class="font-black text-emerald-600">
                            Rp {{ number_format($service->total_amount ?? 0, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="py-8 px-4 text-center text-slate-400 text-xs">
                    Tidak ada data transaksi pada rentang tanggal ini.
                </div>
            @endforelse
        </div>

        <!-- TAMPILAN DESKTOP: TABEL LENGKAP (>= MD) -->
        <div class="hidden md:block p-6 pb-2">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                            <th class="py-3 px-4 rounded-l-xl">Tanggal</th>
                            <th class="py-3 px-4">No. Tiket</th>
                            <th class="py-3 px-4">Pelanggan</th>
                            <th class="py-3 px-4">Perangkat &amp; Teknisi</th>
                            <th class="py-3 px-4">Jasa Servis</th>
                            <th class="py-3 px-4">Sparepart</th>
                            <th class="py-3 px-4">Total</th>
                            <th class="py-3 px-4 text-right rounded-r-xl">Status Bayar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($services as $service)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-4 font-medium text-slate-600">
                                    {{ $service->created_at->format('d/m/Y') }}
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold text-sky-600">
                                    <a href="{{ route('services.show', $service->getKey()) }}" class="hover:underline">
                                        {{ $service->ticket_number }}
                                    </a>
                                </td>
                                <td class="py-3.5 px-4 font-bold text-slate-800">
                                    {{ $service->customer->name }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-medium text-slate-800">{{ $service->device_name }}</div>
                                    <div class="text-[10px] text-slate-400">Teknisi: {{ $service->technician->name ?? 'Belum ditentukan' }}</div>
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-800">
                                    Rp {{ number_format($service->service_fee ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-800">
                                    Rp {{ number_format($service->sparepart_fee ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 font-black text-emerald-600">
                                    Rp {{ number_format($service->total_amount ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    @if ($service->payment_status === 'paid')
                                        <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-black rounded-lg uppercase">LUNAS</span>
                                    @else
                                        <span class="px-2.5 py-1 bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-black rounded-lg uppercase">BELUM BAYAR</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-slate-400 text-xs">Tidak ada data transaksi pada rentang tanggal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($services->count() > 0)
                        <tfoot>
                            <tr class="bg-slate-50 border-t-2 border-slate-200 text-xs font-black text-slate-900">
                                <td colspan="4" class="py-3.5 px-4 uppercase tracking-wider text-[11px] text-slate-500">
                                    Subtotal Halaman Ini ({{ $services->count() }} transaksi)
                                </td>
                                <td class="py-3.5 px-4">
                                    Rp {{ number_format($services->sum('service_fee'), 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4">
                                    Rp {{ number_format($services->sum('sparepart_fee'), 0, ',', '.') }}
                                </td>
                                <td colspan="2" class="py-3.5 px-4 text-emerald-600">
                                    Rp {{ number_format($services->sum('total_amount'), 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>

        <!-- PAGINATION & INFO DATA -->
        @if ($services->total() > 0)
            <div class="px-5 sm:px-6 py-4 bg-slate-50/70 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-xs text-slate-500">
                    Menampilkan <span class="font-bold text-slate-800">{{ $services->firstItem() }}</span>–<span class="font-bold text-slate-800">{{ $services->lastItem() }}</span> dari <span class="font-bold text-slate-800">{{ $services->total() }}</span> transaksi
                </p>
                @if ($services->hasPages())
                    <div>
                        {{ $services->links() }}
                    </div>
                @endif
            </div>
        @endif

    </div>

</div>
@endsection