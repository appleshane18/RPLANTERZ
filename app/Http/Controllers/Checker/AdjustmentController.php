<?php

namespace App\Http\Controllers\Checker;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\InventoryAdjustment;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdjustmentController extends Controller
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('branch');

        $adjustments = InventoryAdjustment::query()
            ->with(['product', 'adjustedBy', 'batch'])
            ->where('branch_id', $user->branch_id)
            ->orderByDesc('adjustment_date')
            ->orderByDesc('adjustment_id')
            ->paginate(12);

        $products = Product::query()
            ->whereHas('inventory', function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id)->where('quantity', '>', 0);
            })
            ->orderBy('name')
            ->get()
            ->map(function (Product $product) use ($user) {
                $inventory = Inventory::query()
                    ->where('product_id', $product->product_id)
                    ->where('branch_id', $user->branch_id)
                    ->first();

                $oldestBatch = ProductBatch::query()
                    ->where('product_id', $product->product_id)
                    ->where('branch_id', $user->branch_id)
                    ->where('quantity_remaining', '>', 0)
                    ->orderBy('date_received')
                    ->orderBy('batch_id')
                    ->first();

                return [
                    'product_id' => $product->product_id,
                    'name' => $product->name,
                    'description' => $product->description ?: $product->unit_of_measure,
                    'stock' => (int) ($inventory?->quantity ?? 0),
                    'fifo_cost' => (float) ($oldestBatch?->unit_cost ?? $product->cost_price),
                    'batch_name' => $oldestBatch?->batch_name,
                    'batch_date' => optional($oldestBatch?->date_received)?->format('M d, Y'),
                ];
            })
            ->values();

        return view('checker.adjustments', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'active' => 'adjustments',
            'adjustments' => $adjustments,
            'products' => $products,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,product_id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'in:expired,spilled,damaged'],
            'adjustment_date' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $this->inventoryService->adjustStock($request->user(), $data);

        return redirect()
            ->route('checker.adjustments.index')
            ->with('success', 'Stock adjustment recorded with FIFO deduction.');
    }
}
