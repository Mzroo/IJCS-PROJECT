<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Lunas - {{ $service->ticket_number }}</title>
    
    <!-- BUNDLE VITE PROYEK (TAILWIND & FONTAWESOME) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ATURAN KHUSUS SAAT DICETAK PRINTER / SAVE AS PDF */
        @page {
            margin: 12mm 14mm;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            html, body {
                background-color: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                display: block !important;
            }
            .invoice-card {
                box-shadow: none !important;
                border: 1px dashed #cbd5e1 !important;
                border-radius: 12px !important;
                width: 100% !important;
                max-width: 380px !important;
                padding: 20px 22px !important;
                margin: 0 auto !important;
            }
        }
    </style>
</head>
<body class="bg-slate-200 min-h-screen flex flex-col items-center justify-start p-4 sm:p-6 font-sans text-slate-800">

    <!-- TOMBOL AKSI ATAS (DISEMBUNYIKAN SAAT DICETAK) -->
    <div class="no-print w-full max-w-sm mb-4 flex items-center justify-between gap-2">
        <button onclick="window.close()" class="px-3.5 py-2 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold rounded-xl transition cursor-pointer flex items-center gap-1.5 shadow-sm border border-slate-200">
            <i class="fa-solid fa-xmark"></i>
            <span>Tutup</span>
        </button>

        <button onclick="window.print()" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition shadow-md shadow-emerald-600/20 flex items-center gap-1.5 cursor-pointer">
            <i class="fa-solid fa-print"></i>
            <span>Cetak Kwitansi</span>
        </button>
    </div>

    <!-- KERTAS KWITANSI / NOTA PELUNASAN -->
    <div class="invoice-card w-full max-w-sm bg-white px-6 py-6 rounded-2xl shadow-xl border border-slate-200/80 space-y-3.5 my-auto">
        
        <!-- HEADER TOKO -->
        <div class="text-center space-y-0.5 border-b border-dashed border-slate-300 pb-3">
            <h1 class="text-base font-black tracking-wider text-slate-900">INDRA JAYA COMPUTER</h1>
            <p class="text-[10px] text-slate-500 leading-tight">Spesialis Servis Laptop &amp; Komputer<br>Jl. Raya Muara Gembong, Bekasi</p>
            <p class="text-[10px] font-bold text-slate-700 pt-0.5">Telp/WA: 0812-3456-7890</p>
        </div>

        <!-- JUDUL KWITANSI & INFO TRANSAKSI -->
        <div class="text-xs space-y-1.5 border-b border-dashed border-slate-300 pb-3">
            <div class="text-center mb-2">
                <span class="inline-block px-3 py-1 rounded-full bg-slate-100 text-slate-800 font-black text-[10px] uppercase tracking-wider">
                    Kwitansi / Nota Pelunasan
                </span>
            </div>

            <div class="flex justify-between items-center gap-3">
                <span class="text-slate-500">No. Tiket:</span>
                <span class="font-bold font-mono text-[#1B4FBF] text-xs">{{ $service->ticket_number }}</span>
            </div>
            <div class="flex justify-between items-center gap-3">
                <span class="text-slate-500">Tanggal Lunas:</span>
                <span class="text-slate-800 font-medium">{{ ($service->pickup_date ?? $service->updated_at)->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between items-center gap-3">
                <span class="text-slate-500">Pelanggan:</span>
                <span class="font-bold text-slate-800 text-right">{{ $service->customer->name }}</span>
            </div>
            <div class="flex justify-between items-center gap-3">
                <span class="text-slate-500">Kasir / Penerima:</span>
                <span class="text-slate-800 font-medium">{{ $service->creator->name ?? 'Admin' }}</span>
            </div>
            @if ($service->technician)
                <div class="flex justify-between items-center gap-3">
                    <span class="text-slate-500">Teknisi:</span>
                    <span class="text-slate-800 font-medium">{{ $service->technician->name }}</span>
                </div>
            @endif
        </div>

        <!-- DETAIL PERANGKAT -->
        <div class="text-xs space-y-1 border-b border-dashed border-slate-300 pb-3">
            <div class="font-bold text-slate-900 uppercase text-[10px] tracking-wider mb-1">Detail Perangkat</div>
            <div class="flex justify-between items-start gap-3">
                <span class="text-slate-500 shrink-0">Perangkat:</span>
                <span class="font-bold text-slate-900 text-right">{{ $service->device_name }}</span>
            </div>
            @if ($service->serial_number)
                <div class="flex justify-between items-center gap-3">
                    <span class="text-slate-500">No. Seri (S/N):</span>
                    <span class="font-mono text-[11px] text-slate-800">{{ $service->serial_number }}</span>
                </div>
            @endif
        </div>

        <!-- RINCIAN BIAYA -->
        <div class="text-xs space-y-1.5 border-b border-dashed border-slate-300 pb-3">
            <div class="font-bold text-slate-900 uppercase text-[10px] tracking-wider mb-1">Rincian Biaya</div>
            <div class="flex justify-between items-center gap-3">
                <span class="text-slate-600">Jasa Servis</span>
                <span class="font-mono font-medium text-slate-900">Rp {{ number_format($service->service_fee ?? 0, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between items-center gap-3">
                <span class="text-slate-600">Sparepart / Komponen</span>
                <span class="font-mono font-medium text-slate-900">Rp {{ number_format($service->sparepart_fee ?? 0, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- TOTAL BAYAR & STEMPEL LUNAS -->
        <div class="space-y-3 pt-0.5">
            <div class="bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 py-2.5 flex justify-between items-center gap-3">
                <span class="text-xs font-black uppercase tracking-wider text-slate-800">Total Bayar</span>
                <span class="font-mono text-base font-black text-slate-900">
                    Rp {{ number_format($service->total_amount ?? 0, 0, ',', '.') }}
                </span>
            </div>

            <div class="text-center">
                <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-xl border-2 border-emerald-600 bg-emerald-50 text-emerald-700 font-black text-xs uppercase tracking-[0.2em]">
                    <i class="fa-solid fa-circle-check text-xs"></i>
                    <span>LUNAS</span>
                </span>
            </div>
        </div>

        <!-- FOOTER & SYARAT GARANSI -->
        <div class="text-[9px] text-center space-y-1 text-slate-500 pt-2.5 border-t border-dashed border-slate-300 leading-relaxed">
            <p class="font-bold text-slate-700">Terima kasih atas kepercayaan Anda!</p>
            <p>* Garansi servis berlaku 7 hari sejak tanggal pengambilan untuk kerusakan yang sama.</p>
            <p>* Nota pelunasan &amp; segel servis wajib dalam keadaan utuh.</p>
        </div>

    </div>

</body>
</html>