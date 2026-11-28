<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Memastikan hanya pelanggan yang dapat menggunakan keranjang.
     */
    private function checkCustomer(): ?JsonResponse
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        if (Auth::user()->role !== 'customer') {
            return response()->json([
                'success' => false,
                'message' => 'Akun admin tidak dapat melakukan pembelian.',
            ], 403);
        }

        return null;
    }

    /**
     * Menampilkan isi keranjang pelanggan.
     */
    public function index(): JsonResponse
    {
        if ($error = $this->checkCustomer()) {
            return $error;
        }

        $cart = Cart::where('user_id', Auth::id())
            ->where('status', 'active')
            ->with(['items.product.images'])
            ->first();

        if (!$cart) {
            return response()->json([
                'success' => true,
                'cart_id' => null,
                'total_quantity' => 0,
                'grand_total' => 0,
                'data' => [],
            ]);
        }

        $items = $cart->items->map(function ($item) {
            $product = $item->product;

            // Abaikan item jika produknya sudah tidak tersedia.
            if (!$product) {
                return null;
            }

            $primaryImage = $product->images
                ->firstWhere('is_primary', 1);

            $image = $primaryImage
                ? $primaryImage->image_path
                : $product->images->first()?->image_path;

            $quantity = (int) $item->quantity;
            $price = (float) $product->price;

            return [
                'cart_item_id' => $item->id,
                'product_id' => $product->id,
                'sku' => $product->sku,
                'name' => $product->name,
                'price' => $price,
                'stock' => (int) $product->stock,
                'quantity' => $quantity,
                'subtotal' => $price * $quantity,
                'image' => $image,
                'image_path' => $image,
                'warranty_type' => $product->warranty_type,
                'warranty_period_months' => $product->warranty_period_months,
            ];
        })->filter()->values();

        return response()->json([
            'success' => true,
            'cart_id' => $cart->id,
            'total_quantity' => $items->sum('quantity'),
            'grand_total' => $items->sum('subtotal'),
            'data' => $items,
        ]);
    }

    /**
     * Menambahkan produk ke keranjang.
     */
    public function add(Request $request): JsonResponse
    {
        if ($error = $this->checkCustomer()) {
            return $error;
        }

        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'min:1'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ], [
            'product_id.required' => 'Produk harus dipilih.',
            'product_id.integer' => 'ID produk tidak valid.',
            'quantity.integer' => 'Jumlah produk tidak valid.',
            'quantity.min' => 'Jumlah produk minimal 1.',
        ]);

        $productId = (int) $validated['product_id'];
        $quantity = (int) ($validated['quantity'] ?? 1);

        try {
            $result = DB::transaction(function () use ($productId, $quantity) {

                // Kunci produk agar stok tidak berubah bersamaan.
                $product = Product::where('id', $productId)
                    ->lockForUpdate()
                    ->first();

                if (!$product || $product->status !== 'active') {
                    return [
                        'error' => true,
                        'status' => 404,
                        'message' => 'Produk tidak ditemukan atau tidak tersedia.',
                    ];
                }

                $stock = (int) $product->stock;

                if ($stock < 1) {
                    return [
                        'error' => true,
                        'status' => 422,
                        'message' => 'Stok produk sedang habis.',
                        'stock_available' => $stock,
                    ];
                }

                if ($quantity > $stock) {
                    return [
                        'error' => true,
                        'status' => 422,
                        'message' => 'Jumlah melebihi stok yang tersedia.',
                        'stock_available' => $stock,
                    ];
                }

                // Mengunci user untuk mencegah pembuatan cart ganda.
                DB::table('users')
                    ->where('id', Auth::id())
                    ->lockForUpdate()
                    ->first();

                // Cari keranjang aktif milik pelanggan.
                $cart = Cart::where('user_id', Auth::id())
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->first();

                // Buat keranjang jika belum tersedia.
                if (!$cart) {
                    $cart = Cart::create([
                        'user_id' => Auth::id(),
                        'status' => 'active',
                    ]);
                }

                // Periksa apakah produk sudah ada di keranjang.
                $item = CartItem::where('cart_id', $cart->id)
                    ->where('product_id', $productId)
                    ->lockForUpdate()
                    ->first();

                if ($item) {
                    $newQuantity = (int) $item->quantity + $quantity;

                    if ($newQuantity > $stock) {
                        return [
                            'error' => true,
                            'status' => 422,
                            'message' => 'Total jumlah produk melebihi stok tersedia.',
                            'stock_available' => $stock,
                        ];
                    }

                    $item->quantity = $newQuantity;
                    $item->save();
                } else {
                    $item = CartItem::create([
                        'cart_id' => $cart->id,
                        'product_id' => $productId,
                        'quantity' => $quantity,
                    ]);
                }

                return [
                    'error' => false,
                    'cart_item_id' => $item->id,
                    'product' => [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => (float) $product->price,
                        'quantity_added' => $quantity,
                        'total_quantity' => (int) $item->quantity,
                    ],
                ];

            }, 3);

            if ($result['error']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                    'stock_available' => $result['stock_available'] ?? null,
                ], $result['status']);
            }

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan ke keranjang.',
                'cart_item_id' => $result['cart_item_id'],
                'product' => $result['product'],
            ]);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menambahkan produk.',
            ], 500);
        }
    }

    /**
     * Mengubah jumlah produk di keranjang.
     */
    public function update(Request $request): JsonResponse
    {
        if ($error = $this->checkCustomer()) {
            return $error;
        }

        $validated = $request->validate([
            'cart_item_id' => ['required', 'integer', 'min:1'],
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'cart_item_id.required' => 'Item keranjang tidak ditemukan.',
            'quantity.required' => 'Jumlah produk harus diisi.',
            'quantity.integer' => 'Jumlah produk tidak valid.',
            'quantity.min' => 'Jumlah produk minimal 1.',
        ]);

        try {
            $result = DB::transaction(function () use ($validated) {

                // Pastikan item benar-benar milik pelanggan.
                $item = CartItem::where('id', $validated['cart_item_id'])
                    ->whereHas('cart', function ($query) {
                        $query->where('user_id', Auth::id())
                            ->where('status', 'active');
                    })
                    ->lockForUpdate()
                    ->first();

                if (!$item) {
                    return [
                        'error' => true,
                        'status' => 404,
                        'message' => 'Item keranjang tidak ditemukan.',
                    ];
                }

                $product = Product::where('id', $item->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$product || $product->status !== 'active') {
                    return [
                        'error' => true,
                        'status' => 404,
                        'message' => 'Produk tidak tersedia.',
                    ];
                }

                $quantity = (int) $validated['quantity'];
                $stock = (int) $product->stock;

                if ($quantity > $stock) {
                    return [
                        'error' => true,
                        'status' => 422,
                        'message' => 'Jumlah melebihi stok yang tersedia.',
                        'stock_available' => $stock,
                    ];
                }

                $item->quantity = $quantity;
                $item->save();

                return [
                    'error' => false,
                    'cart_item_id' => $item->id,
                    'quantity' => $quantity,
                    'subtotal' => (float) $product->price * $quantity,
                ];

            }, 3);

            if ($result['error']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                    'stock_available' => $result['stock_available'] ?? null,
                ], $result['status']);
            }

            return response()->json([
                'success' => true,
                'cart_item_id' => $result['cart_item_id'],
                'quantity' => $result['quantity'],
                'subtotal' => $result['subtotal'],
                'message' => 'Jumlah produk berhasil diperbarui.',
            ]);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui keranjang.',
            ], 500);
        }
    }

    /**
     * Menghapus produk dari keranjang.
     */
    public function delete(Request $request): JsonResponse
    {
        if ($error = $this->checkCustomer()) {
            return $error;
        }

        $validated = $request->validate([
            'cart_item_id' => ['required', 'integer', 'min:1'],
        ], [
            'cart_item_id.required' => 'Item keranjang harus dipilih.',
            'cart_item_id.integer' => 'ID item keranjang tidak valid.',
        ]);

        try {
            $deleted = CartItem::where('id', $validated['cart_item_id'])
                ->whereHas('cart', function ($query) {
                    $query->where('user_id', Auth::id())
                        ->where('status', 'active');
                })
                ->delete();

            if (!$deleted) {
                return response()->json([
                    'success' => false,
                    'message' => 'Item keranjang tidak ditemukan.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil dihapus dari keranjang.',
            ]);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus produk.',
            ], 500);
        }
    }
}
