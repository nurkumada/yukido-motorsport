<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Halaman katalog produk.
     */
    public function index(Request $request): View
    {
        $query = Product::query()
            ->with(['category', 'brand', 'images']);

        // Filter kategori berdasarkan slug atau ID.
        if ($request->filled('category')) {
            $categoryParam = $request->input('category');

            $query->whereHas('category', function ($q) use ($categoryParam) {
                $q->where('slug', $categoryParam)
                    ->orWhere('id', $categoryParam);
            });
        }

        // Filter merek berdasarkan slug atau ID.
        if ($request->filled('brand')) {
            $brandParam = $request->input('brand');

            $query->whereHas('brand', function ($q) use ($brandParam) {
                $q->where('slug', $brandParam)
                    ->orWhere('id', $brandParam);
            });
        }

        // Pencarian produk.
        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Pengurutan produk.
        switch ($request->input('sort', 'newest')) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;

            case 'price_high':
                $query->orderBy('price', 'desc');
                break;

            case 'name':
                $query->orderBy('name', 'asc');
                break;

            default:
                $query->orderByDesc('id');
                break;
        }

        $products = $query
            ->paginate(24)
            ->withQueryString();

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $brands = Brand::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('produk', [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
        ]);
    }

    /**
     * Halaman detail produk berdasarkan slug atau ID.
     */
    public function show(Request $request, ?string $slug = null): View
    {
        $identifier = $slug
            ?? $request->query('slug')
            ?? $request->query('id');

        abort_if(!$identifier, 404, 'Produk tidak ditemukan.');

        $product = Product::query()
            ->with(['category', 'brand', 'images', 'videos'])
            ->where(function ($query) use ($identifier) {
                $query->where('slug', $identifier)
                    ->orWhere('id', $identifier);
            })
            ->firstOrFail();

        $relatedProducts = Product::query()
            ->with(['category', 'brand', 'images'])
            ->where('id', '!=', $product->id)
            ->when($product->category_id, function ($query) use ($product) {
                $query->where('category_id', $product->category_id);
            })
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('detail-produk', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    /**
     * API daftar produk untuk JavaScript Laravel.
     */
    public function detail(Request $request): JsonResponse
{
    $identifier = $request->query('id');

    if (!$identifier) {
        return response()->json([
            'success' => false,
            'message' => 'ID atau slug produk wajib diisi.',
            'data' => null,
        ], 400);
    }

    $product = Product::query()
        ->with(['category', 'brand', 'images', 'videos'])
        ->where('slug', $identifier)
        ->orWhere('id', $identifier)
        ->first();

    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Produk tidak ditemukan.',
            'data' => null,
        ], 404);
    }

    return response()->json([
        'success' => true,
        'message' => 'Detail produk berhasil dimuat.',
        'data' => [
            'id' => $product->id,
            'category_id' => $product->category_id,
            'brand_id' => $product->brand_id,
            'sku' => $product->sku,
            'name' => $product->name,
            'slug' => $product->slug,
            'description' => $product->description,
            'price' => $product->price,
            'stock' => $product->stock,
            'status' => $product->status,
            'weight_gram' => $product->weight_gram,
            'warranty_type' => $product->warranty_type,
            'warranty_period_months' => $product->warranty_period_months,
            'category_name' => $product->category?->name,
            'brand_name' => $product->brand?->name,
            'image_path' => $product->images->first()?->image_path,
            'images' => $product->images,
            'videos' => $product->videos,
        ],
    ]);
}
    
    public function list(Request $request): JsonResponse
    {
        $query = Product::query()
            ->with(['category', 'brand', 'images']);

        // Filter kategori.
        if ($request->filled('category')) {
            $categoryParam = $request->input('category');

            $query->whereHas('category', function ($q) use ($categoryParam) {
                $q->where('slug', $categoryParam)
                    ->orWhere('id', $categoryParam);
            });
        }

        // Pencarian produk.
        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query
            ->orderByDesc('id')
            ->get()
            ->map(function ($product) {
                $primaryImage = $product->images
                    ->sortByDesc('is_primary')
                    ->sortBy('sort_order')
                    ->first();

                return [
                    'id' => $product->id,
                    'category_id' => $product->category_id,
                    'brand_id' => $product->brand_id,
                    'sku' => $product->sku,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'description' => $product->description,
                    'price' => (float) $product->price,
                    'stock' => (int) $product->stock,
                    'status' => $product->status,
                    'weight_gram' => $product->weight_gram,
                    'warranty_type' => $product->warranty_type,
                    'warranty_period_months' => $product->warranty_period_months,
                    'created_at' => $product->created_at,

                    // Format yang digunakan frontend.
                    'category_name' => $product->category?->name,
                    'brand_name' => $product->brand?->name,
                    'image_path' => $primaryImage?->image_path,
                    'image_alt' => $primaryImage?->alt_text,

                    // Tetap sertakan data relasi gambar.
                    'images' => $product->images->values(),
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data produk berhasil dimuat.',
            'data' => $products,
        ]);
    }
}
