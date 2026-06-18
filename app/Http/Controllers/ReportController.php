<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display the sales report / analytics dashboard.
     */
    public function index(Request $request)
    {
        // Parse date inputs, default to last 30 days
        $startDateInput = $request->input('start_date');
        $endDateInput = $request->input('end_date');

        if ($startDateInput && $endDateInput) {
            $startDate = Carbon::parse($startDateInput)->format('Y-m-d');
            $endDate = Carbon::parse($endDateInput)->format('Y-m-d');
        } else {
            // Default: last 30 days
            $startDate = Carbon::now()->subDays(29)->format('Y-m-d');
            $endDate = Carbon::now()->format('Y-m-d');
        }

        $startDateTime = $startDate . ' 00:00:00';
        $endDateTime = $endDate . ' 23:59:59';

        // 1. Overall Summary Stats
        $summary = Transaction::whereBetween('created_at', [$startDateTime, $endDateTime])
            ->selectRaw('
                COALESCE(SUM(total_price), 0) as total_revenue,
                COUNT(*) as transaction_count,
                COALESCE(SUM(CASE WHEN payment_method = "Cash" THEN total_price ELSE 0 END), 0) as cash_revenue,
                COALESCE(SUM(CASE WHEN payment_method = "QRIS" THEN total_price ELSE 0 END), 0) as qris_revenue
            ')
            ->first();

        // 2. Daily Sales Trend (for ApexCharts)
        $dates = [];
        $current = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        while ($current->lte($end)) {
            $dates[$current->format('Y-m-d')] = [
                'date_formatted' => $current->format('d M'),
                'raw_date' => $current->format('Y-m-d'),
                'revenue' => 0,
                'transactions' => 0,
            ];
            $current->addDay();
        }

        $dailySales = Transaction::whereBetween('created_at', [$startDateTime, $endDateTime])
            ->selectRaw('DATE(created_at) as date, SUM(total_price) as total_revenue, COUNT(*) as count')
            ->groupBy('date')
            ->get();

        foreach ($dailySales as $sale) {
            if (isset($dates[$sale->date])) {
                $dates[$sale->date]['revenue'] = (float) $sale->total_revenue;
                $dates[$sale->date]['transactions'] = (int) $sale->count;
            }
        }
        $chartData = array_values($dates);

        // 3. Top 5 Best Selling Products
        $topProducts = TransactionItem::join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->whereBetween('transactions.created_at', [$startDateTime, $endDateTime])
            ->select(
                'transaction_items.product_name',
                'transaction_items.unit_type',
                DB::raw('SUM(transaction_items.quantity) as total_qty'),
                DB::raw('SUM(transaction_items.subtotal) as total_sales')
            )
            ->groupBy('transaction_items.product_id', 'transaction_items.product_name', 'transaction_items.unit_type')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // 4. Sales Distribution by Category
        $categorySales = TransactionItem::join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->leftJoin('products', 'transaction_items.product_id', '=', 'products.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->whereBetween('transactions.created_at', [$startDateTime, $endDateTime])
            ->select(
                DB::raw('COALESCE(categories.name, "Tanpa Kategori") as category_name'),
                DB::raw('SUM(transaction_items.subtotal) as total_sales')
            )
            ->groupBy('category_name')
            ->orderByDesc('total_sales')
            ->get();

        return view('reports.index', compact('startDate', 'endDate', 'summary', 'chartData', 'topProducts', 'categorySales'));
    }

    /**
     * Display transaction history.
     */
    public function history(Request $request)
    {
        $search = $request->input('search');
        $query = Transaction::with('items.product');

        if ($search) {
            $query->where('invoice_number', 'like', "%{$search}%");
        }

        $transactions = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        return view('transactions.history', compact('transactions', 'search'));
    }
}
