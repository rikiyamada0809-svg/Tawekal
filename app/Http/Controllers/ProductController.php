<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        $query = Product::with('category');

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        // Paginate products
        $products = $query->orderBy('name')->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'nullable|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'unit_name' => 'required|string|max:50',
            'sales_type' => 'required|string|max:100',
            'price_main' => 'nullable|numeric|min:0',
            'price_unit' => 'nullable|numeric|min:0',
            'price_half_pack' => 'nullable|numeric|min:0',
            'qty_half_pack' => 'nullable|integer|min:1',
            'price_pack' => 'nullable|numeric|min:0',
            'price_renteng' => 'nullable|numeric|min:0',
            'qty_per_pack' => 'nullable|integer|min:1',
        ], [
            'name.required' => 'Nama barang wajib diisi.',
            'stock.required' => 'Stok wajib diisi.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal adalah 2MB.',
        ]);

        $data = $request->all();

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Apply defaults for multi-unit fields if empty
        $data['price_main'] = $request->filled('price_main') ? $request->price_main : null;
        $data['price_unit'] = $request->filled('price_unit') ? $request->price_unit : 0;
        $data['price_half_pack'] = $request->filled('price_half_pack') ? $request->price_half_pack : 0;
        $data['qty_half_pack'] = $request->filled('qty_half_pack') ? $request->qty_half_pack : 1;
        $data['price_pack'] = $request->filled('price_pack') ? $request->price_pack : 0;
        $data['price_renteng'] = $request->filled('price_renteng') ? $request->price_renteng : 0;
        $data['qty_per_pack'] = $request->filled('qty_per_pack') ? $request->qty_per_pack : 1;

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return redirect()->route('products.edit', $product);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'nullable|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'unit_name' => 'required|string|max:50',
            'sales_type' => 'required|string|max:100',
            'price_main' => 'nullable|numeric|min:0',
            'price_unit' => 'nullable|numeric|min:0',
            'price_half_pack' => 'nullable|numeric|min:0',
            'qty_half_pack' => 'nullable|integer|min:1',
            'price_pack' => 'nullable|numeric|min:0',
            'price_renteng' => 'nullable|numeric|min:0',
            'qty_per_pack' => 'nullable|integer|min:1',
        ], [
            'name.required' => 'Nama barang wajib diisi.',
            'stock.required' => 'Stok wajib diisi.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal adalah 2MB.',
        ]);

        $data = $request->all();

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Apply defaults for multi-unit fields if empty
        $data['price_main'] = $request->filled('price_main') ? $request->price_main : null;
        $data['price_unit'] = $request->filled('price_unit') ? $request->price_unit : 0;
        $data['price_half_pack'] = $request->filled('price_half_pack') ? $request->price_half_pack : 0;
        $data['qty_half_pack'] = $request->filled('qty_half_pack') ? $request->qty_half_pack : 1;
        $data['price_pack'] = $request->filled('price_pack') ? $request->price_pack : 0;
        $data['price_renteng'] = $request->filled('price_renteng') ? $request->price_renteng : 0;
        $data['qty_per_pack'] = $request->filled('qty_per_pack') ? $request->qty_per_pack : 1;

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Barang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Delete image if it exists
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Barang berhasil dihapus.');
    }
}
