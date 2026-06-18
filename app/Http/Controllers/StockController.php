<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockAdjustment;
use Illuminate\Http\Request;

class StockController extends Controller
{
    /**
     * Display stock management page.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        // Fetch low stock products separately when not searching
        $lowStockProducts = collect();
        if (!$search && !$categoryId) {
            $lowStockProducts = Product::with('category')
                ->where('stock', '<', 10)
                ->orderBy('stock')
                ->get();
        }

        $query = Product::with('category');

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        // Exclude low stock from the main list if not filtering, to prevent duplication
        if (!$search && !$categoryId) {
            $query->where('stock', '>=', 10);
        }

        $products = $query->orderBy('name')->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();
        
        // Fetch last 10 stock adjustments history logs
        $adjustments = StockAdjustment::with('product')
            ->latest()
            ->take(10)
            ->get();

        return view('stocks.index', compact('products', 'categories', 'adjustments', 'lowStockProducts', 'search', 'categoryId'));
    }

    /**
     * Handle stock adjustment (Masuk/Keluar).
     */
    public function adjust(Request $request, Product $product)
    {
        $request->validate([
            'type' => 'required|string|in:Masuk,Keluar',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string|max:255',
        ], [
            'type.required' => 'Tipe penyesuaian wajib dipilih.',
            'type.in' => 'Tipe penyesuaian tidak valid.',
            'quantity.required' => 'Jumlah barang wajib diisi.',
            'quantity.integer' => 'Jumlah harus berupa angka.',
            'quantity.min' => 'Jumlah minimal adalah 1.',
        ]);

        $quantity = intval($request->quantity);

        if ($request->type === 'Keluar') {
            if ($product->stock < $quantity) {
                return redirect()->back()->with('error', 'Stok tidak mencukupi untuk pengurangan ini. (Stok ' . $product->name . ' saat ini: ' . $product->stock . ' Pcs)');
            }
            $product->decrement('stock', $quantity);
        } else {
            $product->increment('stock', $quantity);
        }

        // Log adjustment
        StockAdjustment::create([
            'product_id' => $product->id,
            'type' => $request->type,
            'quantity' => $quantity,
            'note' => $request->note ?? 'Penyesuaian Tambah Stok',
        ]);

        return redirect()->route('stocks.index')->with('success', 'Stok ' . $product->name . ' berhasil disesuaikan.');
    }
}
