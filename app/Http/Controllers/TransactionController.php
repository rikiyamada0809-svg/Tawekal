<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\StockAdjustment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display POS transaction page.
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

        // Fetch all products (or paginate, but in POS we want a good scroll list or search)
        $products = $query->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        // Check if there is a transaction to print
        $printTransaction = null;
        if (session('print_transaction_id')) {
            $printTransaction = Transaction::with('items.product')->find(session('print_transaction_id'));
        }

        return view('transactions.index', compact('products', 'categories', 'printTransaction'));
    }

    /**
     * Store a new transaction.
     */
    public function store(Request $request)
    {
        $request->validate([
            'total_price' => 'required|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0',
            'change' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:Cash,QRIS',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.unit_type' => 'required|string|in:Pcs,1/2 Bungkus,Pack,Renteng',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.subtotal' => 'required|numeric|min:0',
        ]);

        if ($request->payment_method === 'Cash' && $request->amount_paid < $request->total_price) {
            return redirect()->back()->with('error', 'Pembayaran tunai kurang dari total belanja.');
        }

        try {
            $transactionData = DB::transaction(function () use ($request) {
                // 1. Generate unique invoice number
                $today = date('Ymd');
                $count = Transaction::whereDate('created_at', today())->count() + 1;
                $invoiceNumber = 'TR-' . $today . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

                // For QRIS, amount_paid is total_price and change is 0
                $amountPaid = $request->payment_method === 'QRIS' ? $request->total_price : $request->amount_paid;
                $change = $request->payment_method === 'QRIS' ? 0 : $request->change;

                // 2. Create main transaction record
                $transaction = Transaction::create([
                    'invoice_number' => $invoiceNumber,
                    'total_price' => $request->total_price,
                    'amount_paid' => $amountPaid,
                    'change' => $change,
                    'payment_method' => $request->payment_method,
                ]);

                // 3. Process each item (validate stock & save items)
                foreach ($request->items as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                    
                    // Determine stock deduction factor in Pcs
                    $factor = 1;
                    if ($item['unit_type'] === '1/2 Bungkus') {
                        $factor = $product->qty_half_pack > 0 ? $product->qty_half_pack : 1;
                    } elseif ($item['unit_type'] === 'Pack' || $item['unit_type'] === 'Renteng') {
                        $factor = $product->qty_per_pack > 0 ? $product->qty_per_pack : 1;
                    }

                    $totalQtyPcs = intval($item['quantity']) * $factor;

                    // Verify stock is sufficient
                    if ($product->stock < $totalQtyPcs) {
                        throw new \Exception('Stok produk "' . $product->name . '" tidak mencukupi untuk penjualan unit ' . $item['unit_type'] . '. (Stok saat ini: ' . $product->stock . ' Pcs, dibutuhkan: ' . $totalQtyPcs . ' Pcs)');
                    }

                    // Decrement product stock
                    $product->decrement('stock', $totalQtyPcs);

                    // Create transaction item record
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'unit_type' => $item['unit_type'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    // Log stock adjustment (Keluar due to sale)
                    StockAdjustment::create([
                        'product_id' => $product->id,
                        'type' => 'Keluar',
                        'quantity' => $totalQtyPcs,
                        'note' => 'Penjualan Nota ' . $invoiceNumber,
                    ]);
                }

                return $transaction;
            });

            // Flash transaction ID to session for receipt modal pop up
            session()->flash('print_transaction_id', $transactionData->id);

            return redirect()->route('transactions.index')->with('success', 'Transaksi ' . $transactionData->invoice_number . ' berhasil diproses.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }
}
