<?php

namespace App\Http\Controllers\Checker;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('branch');

        $batches = ProductBatch::query()
            ->with('product')
            ->where('branch_id', $user->branch_id)
            ->orderByDesc('date_received')
            ->orderByDesc('batch_id')
            ->paginate(12);

        $products = Product::query()->orderBy('name')->get()->map(function (Product $product) use ($user) {
            $inventory = Inventory::query()
                ->where('product_id', $product->product_id)
                ->where('branch_id', $user->branch_id)
                ->first();

            return [
                'product_id' => $product->product_id,
                'name' => $product->name,
                'description' => $product->description ?: $product->unit_of_measure,
                'unit' => $product->unit_of_measure,
                'cost_price' => (float) $product->cost_price,
                'selling_price' => (float) $product->selling_price,
                'markup_percentage' => (float) ($product->markup_percentage ?: 0),
                'stock' => (int) ($inventory?->quantity ?? 0),
            ];
        })->values();

        return view('checker.purchases', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'active' => 'purchases',
            'batches' => $batches,
            'products' => $products,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,product_id'],
            'supplier_name' => ['required', 'string', 'max:150'],
            'batch_name' => ['nullable', 'string', 'max:100'],
            'payment_method' => ['required', 'in:cash,credit'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'date_received' => ['required', 'date'],
            'expiry_date' => ['nullable', 'date', 'after_or_equal:date_received'],
            'price_update_mode' => ['nullable', 'in:markup,manual,keep'],
            'new_selling_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $batch = $this->inventoryService->receivePurchase($request->user(), $data);
        $payLabel = strtolower((string) $batch->payment_method) === 'credit' ? 'Accounts Payable' : 'Cash';

        return redirect()
            ->route('checker.purchases.index')
            ->with(
                'success',
                'Purchase saved, FIFO batch created, and journal posted (Inventory / '.$payLabel.').'
            );
    }
}
