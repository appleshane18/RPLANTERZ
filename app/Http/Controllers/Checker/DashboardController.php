<?php

namespace App\Http\Controllers\Checker;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Inventory;
use App\Models\Notification;
use App\Models\Product;
use App\Models\StockTransfer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('branch');
        $branchId = (int) $user->branch_id;

        $inventoryRows = Inventory::query()
            ->with('product')
            ->where('branch_id', $branchId)
            ->get();

        $productsInStock = $inventoryRows->where('quantity', '>', 0)->count();
        $categories = $inventoryRows
            ->pluck('product.category')
            ->filter()
            ->unique()
            ->count();

        $lowStock = $inventoryRows
            ->filter(fn (Inventory $row) => $row->quantity > 0 && $row->quantity <= (int) $row->reorder_level)
            ->sortBy('quantity')
            ->values();

        $outOfStock = $inventoryRows->where('quantity', '<=', 0)->count();

        $inventoryValue = $inventoryRows->sum(function (Inventory $row) {
            return (int) $row->quantity * (float) ($row->product?->cost_price ?? 0);
        });

        $incomingTransfers = StockTransfer::query()
            ->with(['product', 'sourceBranch'])
            ->where('destination_branch_id', $branchId)
            ->where('status', 'pending')
            ->orderByDesc('transfer_date')
            ->get();

        $recentTransfers = StockTransfer::query()
            ->with(['product', 'sourceBranch', 'destinationBranch'])
            ->where(function ($query) use ($branchId) {
                $query->where('source_branch_id', $branchId)
                    ->orWhere('destination_branch_id', $branchId);
            })
            ->orderByDesc('transfer_date')
            ->limit(8)
            ->get();

        $needsReview = StockTransfer::query()
            ->where('destination_branch_id', $branchId)
            ->where('status', 'completed')
            ->where('discrepancy_quantity', '>', 0)
            ->count();

        $activities = ActivityLog::query()
            ->where('user_id', $user->user_id)
            ->orderByDesc('timestamp')
            ->limit(8)
            ->get();

        $notifications = Notification::query()
            ->where('user_id', $user->user_id)
            ->orderByDesc('date_sent')
            ->limit(6)
            ->get();

        return view('checker.dashboard', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'active' => 'dashboard',
            'productsInStock' => $productsInStock,
            'categories' => $categories,
            'lowStockCount' => $lowStock->count(),
            'outOfStockCount' => $outOfStock,
            'inventoryValue' => $inventoryValue,
            'incomingCount' => $incomingTransfers->count(),
            'needsReviewCount' => $needsReview,
            'lowStock' => $lowStock->take(8),
            'incomingTransfers' => $incomingTransfers->take(8),
            'recentTransfers' => $recentTransfers,
            'activities' => $activities,
            'notifications' => $notifications,
            'productCount' => Product::query()->count(),
        ]);
    }
}
