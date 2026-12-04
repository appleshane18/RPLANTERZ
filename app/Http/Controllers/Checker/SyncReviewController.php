<?php

namespace App\Http\Controllers\Checker;

use App\Http\Controllers\Controller;
use App\Models\InventoryAdjustment;
use App\Models\ProductBatch;
use App\Models\StockTransfer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SyncReviewController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('branch');
        $branchId = (int) $user->branch_id;

        $pendingIncoming = StockTransfer::query()
            ->with(['product', 'sourceBranch'])
            ->where('destination_branch_id', $branchId)
            ->where('status', 'pending')
            ->orderByDesc('transfer_date')
            ->get();

        $discrepancies = StockTransfer::query()
            ->with(['product', 'sourceBranch'])
            ->where('destination_branch_id', $branchId)
            ->where('status', 'completed')
            ->where('discrepancy_quantity', '>', 0)
            ->orderByDesc('received_date')
            ->limit(20)
            ->get();

        $recentPurchases = ProductBatch::query()
            ->with('product')
            ->where('branch_id', $branchId)
            ->orderByDesc('date_received')
            ->limit(10)
            ->get();

        $recentAdjustments = InventoryAdjustment::query()
            ->with('product')
            ->where('branch_id', $branchId)
            ->orderByDesc('adjustment_date')
            ->limit(10)
            ->get();

        return view('checker.sync-review', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'active' => 'sync-review',
            'pendingIncoming' => $pendingIncoming,
            'discrepancies' => $discrepancies,
            'recentPurchases' => $recentPurchases,
            'recentAdjustments' => $recentAdjustments,
        ]);
    }
}
