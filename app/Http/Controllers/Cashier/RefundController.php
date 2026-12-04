<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\ProductBatch;
use App\Models\Refund;
use App\Models\RefundDetail;
use App\Models\SalesItem;
use App\Models\SalesTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RefundController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('branch');

        $refunds = Refund::query()
            ->with(['transaction', 'details.product'])
            ->where('processed_by', $user->user_id)
            ->orderByDesc('refund_date')
            ->paginate(20);

        $recentSales = SalesTransaction::query()
            ->with('items.product')
            ->where('branch_id', $user->branch_id)
            ->where('cashier_id', $user->user_id)
            ->orderByDesc('transaction_date')
            ->limit(30)
            ->get()
            ->map(function (SalesTransaction $sale) {
                $groupedItems = $sale->items
                    ->groupBy('product_id')
                    ->map(function ($rows) {
                        $first = $rows->first();

                        return [
                            'product_id' => (int) $first->product_id,
                            'name' => $first->product?->name,
                            'quantity' => (int) $rows->sum('quantity'),
                            'unit_price' => (float) $first->unit_price,
                        ];
                    })
                    ->values();

                $sale->setAttribute('refund_item_options', $groupedItems);

                return $sale;
            });

        return view('cashier.refunds', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'refunds' => $refunds,
            'recentSales' => $recentSales,
            'active' => 'refunds',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'transaction_id' => ['required', 'integer', 'exists:sales_transactions,transaction_id'],
            'reason' => ['nullable', 'string', 'max:255'],
            'return_condition' => ['required', 'string', 'in:resalable,damaged'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,product_id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $sale = SalesTransaction::query()
            ->with('items')
            ->whereKey($data['transaction_id'])
            ->where('branch_id', $user->branch_id)
            ->firstOrFail();

        DB::transaction(function () use ($user, $data, $sale) {
            $saleItemsByProduct = $sale->items->groupBy('product_id');
            $totalRefund = 0.0;
            $detailRows = [];

            foreach ($data['items'] as $item) {
                $productId = (int) $item['product_id'];
                $quantity = (int) $item['quantity'];
                $soldItems = $saleItemsByProduct->get($productId, collect());
                $soldQty = (int) $soldItems->sum('quantity');

                if ($soldQty < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Refund quantity exceeds sold quantity for product #{$productId}.",
                    ]);
                }

                $unitPrice = (float) ($soldItems->first()->unit_price ?? 0);
                $amount = round($unitPrice * $quantity, 2);
                $totalRefund += $amount;

                $detailRows[] = [
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'amount' => $amount,
                    'sold_items' => $soldItems,
                ];
            }

            $refund = Refund::create([
                'transaction_id' => $sale->transaction_id,
                'processed_by' => $user->user_id,
                'approved_by' => null,
                'total_refund_amount' => $totalRefund,
                'reason' => $data['reason'] ?? null,
                'return_condition' => $data['return_condition'],
                'is_approved' => false,
                'refund_date' => now(),
            ]);

            foreach ($detailRows as $row) {
                RefundDetail::create([
                    'refund_id' => $refund->refund_id,
                    'product_id' => $row['product_id'],
                    'quantity' => $row['quantity'],
                    'amount' => $row['amount'],
                ]);

                if ($data['return_condition'] === 'resalable') {
                    $inventory = Inventory::query()
                        ->where('product_id', $row['product_id'])
                        ->where('branch_id', $user->branch_id)
                        ->lockForUpdate()
                        ->first();

                    if ($inventory) {
                        $inventory->quantity = (int) $inventory->quantity + $row['quantity'];
                        $inventory->last_updated = now();
                        $inventory->save();
                    }

                    /** @var SalesItem|null $firstItem */
                    $firstItem = $row['sold_items']->first();
                    if ($firstItem?->batch_id) {
                        ProductBatch::query()
                            ->whereKey($firstItem->batch_id)
                            ->increment('quantity_remaining', $row['quantity']);
                    }
                }
            }
        });

        return redirect()
            ->route('cashier.refunds.index')
            ->with('success', 'Return recorded and stock updated where applicable. Awaiting owner approval before the refund is posted to accounting.');
    }
}
