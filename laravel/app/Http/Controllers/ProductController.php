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
     * Tampilkan halaman katalog produk (produk.blade.php).
     */
    public function index(Request $request): View
    {
        $query = Product::query()
            ->with(['category', 'brand', 'images']);

        if ($request->filled('category')) {
            $categoryParam = $request->input('category');
            $query->whereHas('category', function ($q) use ($categoryParam) {
                $q->where('slug', $categoryParam)
                    ->orWhere('id', $categoryParam);
            });
        }

        if ($request->filled('brand')) {
            $brandParam = $request->input('brand');
            $query->whereHas('brand', function ($q) use ($brandParam) {
                $q->where('slug', $brandParam)
                    ->orWhere('id', $brandParam);
            });
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->orderByDesc('id')->paginate(24)->withQueryString();
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();
        $brands = Brand::query()->where('is_active', true)->orderBy('name')->get();

        return view('produk', [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
        ]);
    }

    /**
     * Tampilkan halaman detail produk (detail-produk.blade.php).
     */
    public function show(Request $request, ?string $slug = null): View
    {
        $identifier = $slug ?? $request->query('slug') ?? $request->query('id');

        $product = Product::query()
            ->with(['category', 'brand', 'images'])
            ->when($identifier, function ($q) use ($identifier) {
                $q->where('slug', $identifier)
                    ->orWhere('id', $identifier);
            })
            ->firstOrFail();

        $relatedProducts = Product::query()
            ->with(['category', 'brand', 'images'])
            ->where('id', '!=', $product->id)
            ->when($product->category_id, function ($q) use ($product) {
                $q->where('category_id', $product->category_id);
            })
            ->limit(8)
            ->get();

        return view('detail-produk', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    /**
     * Endpoint JSON untuk daftar produk.
     */
    public function list(Request $request): JsonResponse
    {
        $query = Product::query()
            ->with(['category', 'brand', 'images']);

        if ($request->filled('category')) {
            $categoryParam = $request->input('category');
            $query->whereHas('category', function ($q) use ($categoryParam) {
                $q->where('slug', $categoryParam)
                    ->orWhere('id', $categoryParam);
            });
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $products = $query->orderByDesc('id')->get();

        return response()->json([
            'status' => 'success',
            'data' => $products,
        ]);
    }
}