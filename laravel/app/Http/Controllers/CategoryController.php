<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Halaman kategori produk.
     */
    public function index(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount('products')
            ->orderBy('name')
            ->get();

        return view('kategori-produk', [
            'categories' => $categories,
        ]);
    }

    /**
     * API daftar kategori.
     */
    public function list(Request $request): JsonResponse
    {
        $query = Category::query();

        if (!$request->boolean('all')) {
            $query->where('is_active', true);
        }

        $categories = $query
            ->withCount('products')
            ->orderBy('name')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'image_path' => $category->image_path,
                    'is_active' => (bool) $category->is_active,
                    'total_products' => (int) $category->products_count,
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data kategori berhasil dimuat.',
            'data' => $categories,
        ]);
    }
}
