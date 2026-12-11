<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ServiceTicket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class TrackingController extends Controller
{
    /**
     * Halaman Utama Publik (Landing Page Toko & Search Bar Tracking).
     */
    public function home(): View
    {
        $products = Product::where('is_active', true)
            ->latest()
            ->take(4)
            ->get();

        return view('public.home', compact('products'));
    }

    /**
     * Halaman Katalog Semua Produk Publik (Pencarian, Filter Stok, & Urut Harga).
     */
    public function products(Request $request): View
    {
        $query = Product::where('is_active', true);

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->query('stok') === 'ready') {
            $query->where('stock', '>', 0);
        }

        match ($request->query('urut')) {
            'termurah' => $query->orderBy('selling_price', 'asc'),
            'termahal' => $query->orderBy('selling_price', 'desc'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        return view('public.products.index', compact('products'));
    }

    /**
     * Halaman Detail Produk Publik sebelum diarahkan ke Shopee / WhatsApp.
     */
    public function showProduct(string $code): View
    {
        $product = Product::where('code', $code)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedProducts = Product::where('is_active', true)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('public.products.product-detail', compact('product', 'relatedProducts'));
    }

    /**
     * Memproses pencarian manual berdasarkan Nomor Tiket dari form landing page.
     * Dilengkapi Rate Limiting (Maksimal 5x percobaan per menit per IP) & Support Modal AJAX.
     */
    public function search(Request $request): RedirectResponse|JsonResponse
    {
        $executedKey = 'search-ticket:' . $request->ip();

        if (RateLimiter::tooManyAttempts($executedKey, 5)) {
            $seconds = RateLimiter::availableIn($executedKey);
            $message = 'Terlalu banyak percobaan pencarian. Silakan coba lagi dalam ' . $seconds . ' detik.';

            if ($request->ajax()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $message,
                ], 429);
            }

            return redirect()->back()->withErrors([
                'ticket_number' => $message,
            ])->withInput();
        }

        $request->validate([
            'ticket_number' => 'required|string',
        ]);

        RateLimiter::hit($executedKey, 60);

        $ticketNumber = strtoupper(trim($request->ticket_number));

        $service = ServiceTicket::with([
            'customer',
            'technician',
            'detail',
            'statusHistories.user',
        ])->where('ticket_number', $ticketNumber)->first();

        if (! $service) {
            $errorMessage = 'Nomor tiket servis "' . $ticketNumber . '" tidak ditemukan. Mohon periksa kembali nomor tiket pada nota Anda.';

            if ($request->ajax()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $errorMessage,
                ], 404);
            }

            return redirect()->back()->withErrors([
                'ticket_number' => $errorMessage,
            ])->withInput();
        }

        RateLimiter::clear($executedKey);

        if ($request->ajax()) {
            $html = view('public.partials.track-modal', compact('service'))->render();

            return response()->json([
                'status' => 'success',
                'html'   => $html,
            ]);
        }

        return redirect()->route('public.track', $service->tracking_token);
    }

    /**
     * Tampilkan halaman pelacakan publik berdasarkan tracking_token.
     */
    public function track(string $token): View
    {
        $service = ServiceTicket::with([
            'customer',
            'technician',
            'detail',
            'statusHistories.user',
        ])->where('tracking_token', $token)->firstOrFail();

        return view('public.track', compact('service'));
    }
}