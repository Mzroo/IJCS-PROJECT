<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceTicket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Menampilkan rekap laporan transaksi & keuangan servis.
     */
    public function index(Request $request): View
    {
        $startDate     = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate       = $request->input('end_date', now()->endOfMonth()->toDateString());
        $paymentStatus = $request->input('payment_status', 'all');

        // Base query rentang tanggal (untuk kartu ringkasan KPI)
        $baseQuery = ServiceTicket::with(['customer', 'technician', 'creator'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        // Statistik Utama (KPI)
        $totalTickets    = (clone $baseQuery)->count();
        $completedCount  = (clone $baseQuery)->where('status', 'picked_up')->count();
        $totalServiceFee = (clone $baseQuery)->where('payment_status', 'paid')->sum('service_fee');
        $totalSparepart  = (clone $baseQuery)->where('payment_status', 'paid')->sum('sparepart_fee');
        $totalOmset      = (clone $baseQuery)->where('payment_status', 'paid')->sum('total_amount');
        $unpaidAmount    = (clone $baseQuery)
            ->where('payment_status', 'unpaid')
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        // Rekap Produktivitas Teknisi pada periode terpilih (tanpa butuh relasi tambahan di Model User)
        $technicianStats = User::where('role', 'teknisi')
            ->where('is_active', true)
            ->get()
            ->map(function ($tech) use ($startDate, $endDate) {
                $paidTickets = ServiceTicket::where('technician_id', $tech->getKey())
                    ->where('payment_status', 'paid')
                    ->whereDate('created_at', '>=', $startDate)
                    ->whereDate('created_at', '<=', $endDate);

                $tech->finished_count          = (clone $paidTickets)->count();
                $tech->total_service_generated = (clone $paidTickets)->sum('service_fee');

                return $tech;
            });

        // Query tabel transaksi (menerapkan filter status bayar jika dipilih)
        $tableQuery = clone $baseQuery;
        if ($paymentStatus === 'paid') {
            $tableQuery->where('payment_status', 'paid');
        } elseif ($paymentStatus === 'unpaid') {
            $tableQuery->where('payment_status', 'unpaid')
                       ->where('status', '!=', 'cancelled');
        }

        $services = $tableQuery->latest()->paginate(15)->withQueryString();

        return view('admin.reports.index', compact(
            'services',
            'startDate',
            'endDate',
            'paymentStatus',
            'totalTickets',
            'completedCount',
            'totalServiceFee',
            'totalSparepart',
            'totalOmset',
            'unpaidAmount',
            'technicianStats'
        ));
    }

    /**
     * Tampilan cetak / cetak PDF laporan keuangan.
     */
    public function print(Request $request): View
    {
        $startDate     = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate       = $request->input('end_date', now()->endOfMonth()->toDateString());
        $paymentStatus = $request->input('payment_status', 'all');

        $baseQuery = ServiceTicket::with(['customer', 'technician', 'creator'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        $totalTickets    = (clone $baseQuery)->count();
        $completedCount  = (clone $baseQuery)->where('status', 'picked_up')->count();
        $totalServiceFee = (clone $baseQuery)->where('payment_status', 'paid')->sum('service_fee');
        $totalSparepart  = (clone $baseQuery)->where('payment_status', 'paid')->sum('sparepart_fee');
        $totalOmset      = (clone $baseQuery)->where('payment_status', 'paid')->sum('total_amount');
        $unpaidAmount    = (clone $baseQuery)
            ->where('payment_status', 'unpaid')
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        $tableQuery = clone $baseQuery;
        if ($paymentStatus === 'paid') {
            $tableQuery->where('payment_status', 'paid');
        } elseif ($paymentStatus === 'unpaid') {
            $tableQuery->where('payment_status', 'unpaid')
                       ->where('status', '!=', 'cancelled');
        }

        $services = $tableQuery->latest()->get();

        return view('admin.reports.print', compact(
            'services',
            'startDate',
            'endDate',
            'paymentStatus',
            'totalTickets',
            'completedCount',
            'totalServiceFee',
            'totalSparepart',
            'totalOmset',
            'unpaidAmount'
        ));
    }
}