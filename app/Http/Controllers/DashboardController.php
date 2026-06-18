<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function index()
    {
        $todayStart = Carbon::today()->startOfDay();
        $todayEnd = Carbon::today()->endOfDay();
        $yesterdayStart = Carbon::yesterday()->startOfDay();
        $yesterdayEnd = Carbon::yesterday()->endOfDay();

        // 1. Today's Revenue and comparison with Yesterday
        $todaySales = Transaction::whereBetween('created_at', [$todayStart, $todayEnd])->sum('total_price');
        $yesterdaySales = Transaction::whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])->sum('total_price');

        $salesChange = 0;
        if ($yesterdaySales > 0) {
            $salesChange = (($todaySales - $yesterdaySales) / $yesterdaySales) * 100;
        }

        // 2. Today's Transactions and comparison with Yesterday
        $todayTransactions = Transaction::whereBetween('created_at', [$todayStart, $todayEnd])->count();
        $yesterdayTransactions = Transaction::whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])->count();

        $transactionsChange = 0;
        if ($yesterdayTransactions > 0) {
            $transactionsChange = (($todayTransactions - $yesterdayTransactions) / $yesterdayTransactions) * 100;
        }

        // 3. Low Stock Items (Stock < 15 Pcs)
        $lowStockCount = Product::where('stock', '<', 15)->count();

        // 4. Weekly Sales Chart Data (Last 7 Days)
        $dayNamesMap = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];

        $weeklySales = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $weeklySales[$date->format('Y-m-d')] = [
                'day' => $dayNamesMap[$date->format('l')] ?? $date->format('l'),
                'date' => $date->format('d M'),
                'revenue' => 0,
                'transactions' => 0,
            ];
        }

        $salesData = Transaction::where('created_at', '>=', Carbon::today()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as date, SUM(total_price) as total_rev, COUNT(*) as total_tx')
            ->groupBy('date')
            ->get();

        foreach ($salesData as $data) {
            if (isset($weeklySales[$data->date])) {
                $weeklySales[$data->date]['revenue'] = (float)$data->total_rev;
                $weeklySales[$data->date]['transactions'] = (int)$data->total_tx;
            }
        }
        $chartData = array_values($weeklySales);

        // 5. Recent 5 Transactions
        $recentTransactions = Transaction::orderByDesc('created_at')->limit(5)->get();

        // 6. Top 5 Best Selling Products (of all time)
        $topProducts = TransactionItem::select(
                'product_name',
                'unit_type',
                DB::raw('SUM(quantity) as total_qty'),
                DB::raw('SUM(subtotal) as total_sales')
            )
            ->groupBy('product_id', 'product_name', 'unit_type')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'todaySales',
            'yesterdaySales',
            'salesChange',
            'todayTransactions',
            'yesterdayTransactions',
            'transactionsChange',
            'lowStockCount',
            'chartData',
            'recentTransactions',
            'topProducts'
        ));
    }
}
