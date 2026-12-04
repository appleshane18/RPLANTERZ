<?php

namespace App\Http\Controllers\Checker;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\StockTransfer;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransferController extends Controller
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('branch');
        $branchId = (int) $user->branch_id;
        $tab = $request->get('tab', 'incoming');

        $transfers = StockTransfer::query()
            ->with(['product', 'sourceBranch', 'destinationBranch', 'requestedBy', 'receivedBy'])
            ->where(function ($query) use ($branchId) {
                $query->where('source_branch_id', $branchId)
                    ->orWhere('destination_branch_id', $branchId);
            })
            ->orderByDesc('transfer_date')
            ->paginate(15)
            ->withQueryString();

        $incoming = StockTransfer::query()
            ->with(['product', 'sourceBranch', 'requestedBy'])
            ->where('destination_branch_id', $branchId)
            ->where('status', 'pending')
            ->orderByDesc('transfer_date')
            ->get();

        $selectedId = (int) $request->get('transfer', $incoming->first()?->transfer_id ?? 0);
        $selected = $incoming->firstWhere('transfer_id', $selectedId) ?? $incoming->first();

        $products = Product::query()
            ->whereHas('inventory', function ($query) use ($branchId) {
                $query->where('branch_id', $branchId)->where('quantity', '>', 0);
            })
            ->orderBy('name')
            ->get();

        $stockMap = Inventory::query()
            ->where('branch_id', $branchId)
            ->pluck('quantity', 'product_id');

        $branches = Branch::query()
            ->where('branch_id', '!=', $branchId)
            ->orderBy('branch_name')
            ->get();

        return view('checker.transfers', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'active' => 'transfers',
            'tab' => in_array($tab, ['send', 'incoming', 'history'], true) ? $tab : 'incoming',
            'transfers' => $transfers,
            'incoming' => $incoming,
            'selected' => $selected,
            'products' => $products,
            'stockMap' => $stockMap,
            'branches' => $branches,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,product_id'],
            'destination_branch_id' => ['required', 'integer', 'exists:branches,branch_id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $this->inventoryService->createTransfer($request->user(), $data);

        return redirect()
            ->route('checker.transfers.index', ['tab' => 'history'])
            ->with('success', 'Stock transfer created and source inventory updated.');
    }

    public function receive(Request $request, StockTransfer $transfer): RedirectResponse
    {
        $data = $request->validate([
            'quantity_received' => ['required', 'integer', 'min:0'],
            'discrepancy_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $received = $this->inventoryService->receiveTransfer($request->user(), $transfer, $data);

        return redirect()
            ->route('checker.transfers.index', [
                'tab' => 'history',
                'receipt' => $received->transfer_id,
            ])
            ->with('success', 'Transfer receipt confirmed.');
    }
}
