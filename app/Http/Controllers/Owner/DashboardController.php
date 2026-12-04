<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\AccountsReceivable;
use App\Models\ActivityLog;
use App\Models\Inventory;
use App\Models\Refund;
use App\Models\SalesItem;
use App\Models\SalesTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();
        $thirtyDaysAgo = now()->subDays(30);

        $todaySales = (float) SalesTransaction::query()
            ->whereDate('transaction_date', $today)
            ->sum('total_amount');

        $monthSales = (float) SalesTransaction::query()
            ->whereDate('transaction_date', '>=', $monthStart)
            ->sum('total_amount');

        $inventoryValue = (float) Inventory::query()
            ->join('products', 'inventory.product_id', '=', 'products.product_id')
            ->selectRaw('SUM(inventory.quantity * products.cost_price) as value')
            ->value('value');

        $openAr = (float) AccountsReceivable::query()
            ->whereIn('status', ['open', 'partial'])
            ->sum('balance_remaining');

        $pendingRefunds = Refund::query()->where('is_approved', false)->whereNull('approved_by')->count();

        $lowStockCount = Inventory::query()
            ->where('quantity', '>', 0)
            ->whereColumn('quantity', '<=', 'reorder_level')
            ->count();

        $moverRows = SalesItem::query()
            ->select('product_id', DB::raw('SUM(quantity) as qty_sold'))
            ->whereHas('transaction', fn ($q) => $q->where('transaction_date', '>=', $thirtyDaysAgo))
            ->groupBy('product_id')
            ->orderByDesc('qty_sold')
            ->with('product')
            ->get();

        $fastMovers = $moverRows->take(5);
        $slowMovers = $moverRows->sortBy('qty_sold')->take(5)->values();

        $recentSales = SalesTransaction::query()
            ->with(['branch', 'cashier'])
            ->orderByDesc('transaction_date')
            ->limit(8)
            ->get();

        $recentActivity = ActivityLog::query()
            ->with('user')
            ->orderByDesc('timestamp')
            ->limit(10)
            ->get();

        return view('owner.dashboard', [
            'active' => 'dashboard',
            'todaySales' => $todaySales,
            'monthSales' => $monthSales,
            'inventoryValue' => $inventoryValue,
            'openAr' => $openAr,
            'pendingRefunds' => $pendingRefunds,
            'lowStockCount' => $lowStockCount,
            'fastMovers' => $fastMovers,
            'slowMovers' => $slowMovers,
            'recentSales' => $recentSales,
            'recentActivity' => $recentActivity,
        ]);
    }
}