<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\AccountsReceivable;
use App\Models\ActivityLog;
use App\Models\Branch;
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
        $branches = Branch::query()->orderBy('branch_name')->get();
        $branchId = $request->filled('branch_id') ? (int) $request->query('branch_id') : null;
        if ($branchId && ! $branches->contains(fn (Branch $branch) => (int) $branch->branch_id === $branchId)) {
            $branchId = null;
        }

        $selectedBranch = $branchId
            ? $branches->firstWhere('branch_id', $branchId)
            : null;

        $today = now()->toDateString();
        $monthStart = now()->copy()->startOfMonth()->toDateString();
        $thirtyDaysAgo = now()->copy()->subDays(29)->startOfDay();
        $sevenDaysAgo = now()->copy()->subDays(6)->startOfDay();

        $salesQuery = fn () => SalesTransaction::query()
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId));

        $todaySales = (float) $salesQuery()
            ->whereDate('transaction_date', $today)
            ->sum('total_amount');

        $monthSales = (float) $salesQuery()
            ->whereDate('transaction_date', '>=', $monthStart)
            ->sum('total_amount');

        $inventoryValue = (float) Inventory::query()
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->join('products', 'inventory.product_id', '=', 'products.product_id')
            ->selectRaw('COALESCE(SUM(inventory.quantity * products.cost_price), 0) as value')
            ->value('value');

        $openAr = (float) AccountsReceivable::query()
            ->whereIn('status', ['open', 'partial'])
            ->when($branchId, function ($q) use ($branchId) {
                $q->whereHas('transaction', fn ($sale) => $sale->where('branch_id', $branchId));
            })
            ->sum('balance_remaining');

        $pendingRefunds = Refund::query()
            ->where('is_approved', false)
            ->whereNull('approved_by')
            ->when($branchId, function ($q) use ($branchId) {
                $q->whereHas('transaction', fn ($sale) => $sale->where('branch_id', $branchId));
            })
            ->count();

        $lowStockCount = Inventory::query()
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->where('quantity', '>', 0)
            ->whereColumn('quantity', '<=', 'reorder_level')
            ->count();

        $moverRows = SalesItem::query()
            ->select('product_id', DB::raw('SUM(quantity) as qty_sold'))
            ->whereHas('transaction', function ($q) use ($thirtyDaysAgo, $branchId) {
                $q->where('transaction_date', '>=', $thirtyDaysAgo)
                    ->when($branchId, fn ($inner) => $inner->where('branch_id', $branchId));
            })
            ->groupBy('product_id')
            ->orderByDesc('qty_sold')
            ->with('product')
            ->get();

        $fastMovers = $moverRows->take(5);
        $slowMovers = $moverRows->sortBy('qty_sold')->take(5)->values();

        $recentSales = $salesQuery()
            ->with(['branch', 'cashier'])
            ->orderByDesc('transaction_date')
            ->limit(8)
            ->get();

        $recentActivity = ActivityLog::query()
            ->with('user')
            ->when($branchId, function ($q) use ($branchId) {
                $q->whereHas('user', fn ($user) => $user->where('branch_id', $branchId));
            })
            ->orderByDesc('timestamp')
            ->limit(10)
            ->get();

        $trendDays = collect(range(0, 6))->map(fn (int $offset) => now()->copy()->subDays(6 - $offset)->startOfDay());

        $dailySales = $salesQuery()
            ->where('transaction_date', '>=', $sevenDaysAgo)
            ->selectRaw('DATE(transaction_date) as sale_date, COALESCE(SUM(total_amount), 0) as total')
            ->groupBy(DB::raw('DATE(transaction_date)'))
            ->pluck('total', 'sale_date');

        $salesTrend = $trendDays->map(function ($day) use ($dailySales) {
            $key = $day->toDateString();

            return [
                'label' => $day->format('M j'),
                'date' => $key,
                'total' => (float) ($dailySales[$key] ?? 0),
            ];
        })->values()->all();

        $branchTrendSeries = [];
        if (! $branchId) {
            $branchDaily = SalesTransaction::query()
                ->where('transaction_date', '>=', $sevenDaysAgo)
                ->selectRaw('branch_id, DATE(transaction_date) as sale_date, COALESCE(SUM(total_amount), 0) as total')
                ->groupBy('branch_id', DB::raw('DATE(transaction_date)'))
                ->get()
                ->groupBy('branch_id');

            $palette = ['#2879d0', '#824bd1', '#0f766e', '#d97706', '#dc2626'];
            foreach ($branches->values() as $index => $branch) {
                $rows = $branchDaily->get($branch->branch_id, collect())->keyBy(
                    fn ($row) => (string) $row->sale_date
                );
                $branchTrendSeries[] = [
                    'branch_id' => (int) $branch->branch_id,
                    'name' => $branch->branch_name,
                    'color' => $palette[$index % count($palette)],
                    'points' => $trendDays->map(function ($day) use ($rows) {
                        $key = $day->toDateString();

                        return (float) ($rows[$key]->total ?? 0);
                    })->values()->all(),
                ];
            }
        }

        $branchComparison = $branches->map(function (Branch $branch) use ($monthStart) {
            $total = (float) SalesTransaction::query()
                ->where('branch_id', $branch->branch_id)
                ->whereDate('transaction_date', '>=', $monthStart)
                ->sum('total_amount');

            return [
                'branch_id' => (int) $branch->branch_id,
                'name' => $branch->branch_name,
                'total' => $total,
            ];
        })->values();

        $categorySales = SalesItem::query()
            ->join('sales_transactions', 'sales_items.transaction_id', '=', 'sales_transactions.transaction_id')
            ->join('products', 'sales_items.product_id', '=', 'products.product_id')
            ->when($branchId, fn ($q) => $q->where('sales_transactions.branch_id', $branchId))
            ->whereDate('sales_transactions.transaction_date', '>=', $monthStart)
            ->selectRaw('COALESCE(products.category, \'Uncategorized\') as category, COALESCE(SUM(sales_items.subtotal), 0) as total')
            ->groupBy('products.category')
            ->orderByDesc('total')
            ->limit(6)
            ->get()
            ->map(fn ($row) => [
                'category' => $row->category,
                'total' => (float) $row->total,
            ]);

        $maxCategory = max(1.0, (float) ($categorySales->max('total') ?: 0));
        $categorySales = $categorySales->map(function (array $row) use ($maxCategory) {
            $row['percent'] = round(($row['total'] / $maxCategory) * 100);

            return $row;
        })->values();

        return view('owner.dashboard', [
            'active' => 'dashboard',
            'branches' => $branches,
            'branchId' => $branchId,
            'selectedBranch' => $selectedBranch,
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
            'salesTrend' => $salesTrend,
            'branchTrendSeries' => $branchTrendSeries,
            'branchComparison' => $branchComparison,
            'categorySales' => $categorySales,
        ]);
    }
}
