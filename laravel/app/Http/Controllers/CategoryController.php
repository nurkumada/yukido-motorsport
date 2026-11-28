<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Tampilkan halaman kategori produk (kategori-produk.blade.php).
     */
    public function index(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('kategori-produk', [
            'categories' => $categories,
        ]);
    }

    /**
     * Endpoint JSON untuk data kategori (menggantikan backend/categories/index.php).
     */
    public function list(Request $request): JsonResponse
    {
        $query = Category::query();

        if (! $request->boolean('all')) {
            $query->where('is_active', true);
        }

        $categories = $query->orderBy('name')->get();

        return response()->json([
            'status' => 'success',
            'data' => $categories,
        ]);
    }
}