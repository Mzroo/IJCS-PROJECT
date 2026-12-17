<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'all');
        $search = $request->query('search');

        $query = Product::query();

        // Filter berdasarkan tab
        if ($tab === 'active') {
            $query->where('is_active', true);
        } elseif ($tab === 'inactive') {
            $query->where('is_active', false);
        } elseif ($tab === 'low_stock') {
            $query->whereColumn('stock', '<=', 'min_stock');
        } elseif ($tab === 'internal') {
            $query->where(function ($q) {
                $q->whereNull('shopee_url')->orWhere('shopee_url', '');
            });
        }

        // Filter pencarian berdasarkan kode atau nama produk
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'LIKE', "%{$search}%")
                  ->orWhere('name', 'LIKE', "%{$search}%");
            });
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        // Counter tab & mini stats
        $counts = [
            'all'       => Product::count(),
            'active'    => Product::where('is_active', true)->count(),
            'inactive'  => Product::where('is_active', false)->count(),
            'low_stock' => Product::whereColumn('stock', '<=', 'min_stock')->count(),
            'internal'  => Product::where(function ($q) {
                $q->whereNull('shopee_url')->orWhere('shopee_url', '');
            })->count(),
            'shopee'    => Product::whereNotNull('shopee_url')->where('shopee_url', '!=', '')->count(),
        ];

        $editingProduct = old('form_type') === 'edit'
            ? Product::find(old('product_id'))
            : null;

        return view('admin.product.index', compact('products', 'editingProduct', 'tab', 'search', 'counts'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.products.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255', 'unique:products,code'],
            'name' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'shopee_url' => ['nullable', 'url', 'max:500'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $image = $validated['image'];
        unset($validated['image']);
        $validated['image_path'] = $this->storeImage($image);

        Product::create([...$validated, 'is_active' => true]);

        return redirect()->route('admin.products.index')
            ->with('status', 'Produk baru berhasil ditambahkan!');
    }

    public function edit(Product $product): RedirectResponse
    {
        return redirect()->route('admin.products.index');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:255', Rule::unique('products', 'code')->ignore($product->getKey())],
            'name' => ['required', 'string', 'max:255'],
            'image' => [Rule::requiredIf(blank($product->image_path)), 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'shopee_url' => ['nullable', 'url', 'max:500'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $image = $validated['image'] ?? null;
        unset($validated['image']);

        if ($image !== null) {
            $oldImagePath = $product->image_path;
            $validated['image_path'] = $this->storeImage($image);
            $product->update($validated);

            if ($oldImagePath !== null) {
                Storage::disk('public')->delete($oldImagePath);
            }
        } else {
            $product->update($validated);
        }

        return redirect()->route('admin.products.index')
            ->with('status', 'Data produk berhasil diperbarui!');
    }

    public function toggleStatus(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        $statusText = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->back()->with('status', "Produk {$product->name} berhasil {$statusText}.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->serviceSpareparts()->exists()) {
            return redirect()->back()->withErrors([
                'error' => "Produk {$product->name} tidak dapat dihapus karena sudah tercatat pada riwayat servis. Nonaktifkan produk jika tidak digunakan lagi.",
            ]);
        }

        $imagePath = $product->image_path;
        $product->delete();

        if ($imagePath !== null) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()->route('admin.products.index')
            ->with('status', 'Data produk berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids'   => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:products,id'],
        ]);

        $products = Product::whereIn('id', $validated['ids'])->get();
        $deletedCount = 0;
        $skippedNames = [];

        foreach ($products as $product) {
            if ($product->serviceSpareparts()->exists()) {
                $skippedNames[] = $product->name;
                continue;
            }

            $imagePath = $product->image_path;
            $product->delete();

            if ($imagePath !== null) {
                Storage::disk('public')->delete($imagePath);
            }

            $deletedCount++;
        }

        $redirect = redirect()->back();

        if ($deletedCount > 0) {
            $redirect->with('status', "{$deletedCount} produk berhasil dihapus.");
        }

        if (count($skippedNames) > 0) {
            $redirect->withErrors([
                'error' => 'Produk berikut tidak dihapus karena sudah tercatat pada riwayat servis: ' . implode(', ', $skippedNames) . '.',
            ]);
        }

        return $redirect;
    }

    /**
     * Kompres dan ubah ukuran gambar produk otomatis ke WebP (maks 800x800 px)
     * agar ringan dimuat di katalog publik maupun panel admin.
     */
    private function storeImage(UploadedFile $image): string
    {
        if (function_exists('imagecreatefromstring') && function_exists('imagewebp')) {
            $rawContent = file_get_contents($image->getRealPath());
            $source = $rawContent !== false ? @imagecreatefromstring($rawContent) : false;

            if ($source !== false) {
                $origWidth = imagesx($source);
                $origHeight = imagesy($source);
                $maxDimension = 800;

                if ($origWidth > $maxDimension || $origHeight > $maxDimension) {
                    $ratio = min($maxDimension / $origWidth, $maxDimension / $origHeight);
                    $newWidth = (int) round($origWidth * $ratio);
                    $newHeight = (int) round($origHeight * $ratio);

                    $resized = imagecreatetruecolor($newWidth, $newHeight);
                    imagealphablending($resized, false);
                    imagesavealpha($resized, true);
                    imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
                    imagedestroy($source);
                    $source = $resized;
                } else {
                    imagepalettetotruecolor($source);
                    imagealphablending($source, true);
                    imagesavealpha($source, true);
                }

                ob_start();
                $encoded = imagewebp($source, null, 80);
                $webpData = ob_get_clean();
                imagedestroy($source);

                if ($encoded && $webpData !== false) {
                    $filename = 'products/' . Str::uuid() . '.webp';

                    if (! Storage::disk('public')->put($filename, $webpData)) {
                        throw new RuntimeException('Gambar produk gagal disimpan ke storage.');
                    }

                    return $filename;
                }
            }
        }

        // Fallback simpan file asli jika ekstensi GD/WebP tidak tersedia di server
        $path = $image->store('products', 'public');

        if ($path === false) {
            throw new RuntimeException('Gambar produk gagal disimpan.');
        }

        return $path;
    }
}