<?php

namespace App\Services;

use App\Models\AccountsReceivable;
use App\Models\Inventory;
use App\Models\Notification;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\SalesItem;
use App\Models\SalesTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class SaleService
{
    /**
     * @param  array{
     *   items: list<array{product_id:int, quantity:int}>,
     *   payment_method: string,
     *   cash_tendered?: float|int|string|null,
     *   customer_name?: string|null,
     *   customer_contact?: string|null,
     *   discount_amount?: float|int|string|null,
     *   client_uuid?: string|null,
     *   sync_status?: string|null,
     * }  $payload
     */
    public function createSale(User $cashier, array $payload): SalesTransaction
    {
        if (! $cashier->branch_id) {
            throw ValidationException::withMessages([
                'branch' => 'Cashier account has no assigned branch.',
            ]);
        }

        $items = $payload['items'] ?? [];
        if (count($items) === 0) {
            throw ValidationException::withMessages([
                'items' => 'Cart is empty.',
            ]);
        }

        $paymentMethod = strtolower((string) ($payload['payment_method'] ?? 'cash'));
        if (! in_array($paymentMethod, ['cash', 'credit', 'account'], true)) {
            throw ValidationException::withMessages([
                'payment_method' => 'Invalid payment method.',
            ]);
        }

        if (in_array($paymentMethod, ['credit', 'account'], true)) {
            $paymentMethod = 'credit';
            if (blank($payload['customer_name'] ?? null)) {
                throw ValidationException::withMessages([
                    'customer_name' => 'Customer name is required for On Account sales.',
                ]);
            }
        }

        return DB::transaction(function () use ($cashier, $payload, $items, $paymentMethod) {
            $branchId = (int) $cashier->branch_id;
            $normalizedItems = $this->normalizeItems($items);
            $lineResults = [];
            $subtotal = 0.0;

            foreach ($normalizedItems as $item) {
                $product = Product::query()
                    ->whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => "Product #{$item['product_id']} was not found.",
                    ]);
                }

                $inventory = Inventory::query()
                    ->where('product_id', $product->product_id)
                    ->where('branch_id', $branchId)
                    ->lockForUpdate()
                    ->first();

                if (! $inventory) {
                    throw ValidationException::withMessages([
                        'items' => "No inventory record for {$product->name} at this branch.",
                    ]);
                }

                $available = (int) $inventory->quantity;
                if ($available < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Insufficient stock for {$product->name}. Available: {$available}.",
                    ]);
                }

                $allocations = $this->allocateFifo(
                    (int) $product->product_id,
                    $branchId,
                    $item['quantity'],
                    (float) $product->cost_price
                );

                $lineSubtotal = round((float) $product->selling_price * $item['quantity'], 2);
                $subtotal += $lineSubtotal;

                $lineResults[] = [
                    'product' => $product,
                    'inventory' => $inventory,
                    'quantity' => $item['quantity'],
                    'unit_price' => (float) $product->selling_price,
                    'subtotal' => $lineSubtotal,
                    'allocations' => $allocations,
                ];
            }

            $discount = round((float) ($payload['discount_amount'] ?? 0), 2);
            if ($discount < 0) {
                $discount = 0;
            }

            $total = max(round($subtotal - $discount, 2), 0);
            $cashTendered = 0.0;
            $changeAmount = 0.0;

            if ($paymentMethod === 'cash') {
                $cashTendered = round((float) ($payload['cash_tendered'] ?? 0), 2);
                if ($cashTendered < $total) {
                    throw ValidationException::withMessages([
                        'cash_tendered' => 'Cash tendered is less than the total amount due.',
                    ]);
                }
                $changeAmount = round($cashTendered - $total, 2);
            }

            $transaction = SalesTransaction::create([
                'cashier_id' => $cashier->user_id,
                'branch_id' => $branchId,
                'receipt_number' => $this->generateReceiptNumber($branchId),
                'subtotal_amount' => $subtotal,
                'discount_amount' => $discount,
                'total_amount' => $total,
                'cash_tendered' => $cashTendered,
                'change_amount' => $changeAmount,
                'payment_method' => $paymentMethod,
                'sync_status' => $payload['sync_status'] ?? 'synced',
                'transaction_date' => now(),
            ]);

            foreach ($lineResults as $line) {
                foreach ($line['allocations'] as $allocation) {
                    SalesItem::create([
                        'transaction_id' => $transaction->transaction_id,
                        'product_id' => $line['product']->product_id,
                        'batch_id' => $allocation['batch_id'],
                        'quantity' => $allocation['quantity'],
                        'unit_price' => $line['unit_price'],
                        'unit_cost_fifo' => $allocation['unit_cost'],
                        'subtotal' => round($line['unit_price'] * $allocation['quantity'], 2),
                    ]);

                    if ($allocation['batch_id']) {
                        ProductBatch::query()
                            ->whereKey($allocation['batch_id'])
                            ->decrement('quantity_remaining', $allocation['quantity']);
                    }
                }

                $line['inventory']->quantity = max(
                    (int) $line['inventory']->quantity - $line['quantity'],
                    0
                );
                $line['inventory']->last_updated = now();
                $line['inventory']->save();

                $this->maybeNotifyLowStock(
                    $cashier,
                    $line['product'],
                    (int) $line['inventory']->quantity,
                    (int) ($line['inventory']->reorder_level ?? 0)
                );
            }

            if ($paymentMethod === 'credit') {
                AccountsReceivable::create([
                    'transaction_id' => $transaction->transaction_id,
                    'customer_name' => trim((string) $payload['customer_name']),
                    'customer_contact' => $payload['customer_contact'] ?? null,
                    'total_amount_due' => $total,
                    'balance_remaining' => $total,
                    'due_date' => now()->addDays(30)->toDateString(),
                    'status' => 'open',
                ]);
            }

            $transaction->load(['items.product', 'receivable', 'cashier', 'branch']);
            app(AccountingService::class)->postSale($transaction);

            return $transaction;
        });
    }

    /**
     * @param  list<array{product_id:int|string, quantity:int|string}>  $items
     * @return list<array{product_id:int, quantity:int}>
     */
    private function normalizeItems(array $items): array
    {
        $grouped = [];

        foreach ($items as $item) {
            $productId = (int) ($item['product_id'] ?? 0);
            $quantity = (int) ($item['quantity'] ?? 0);

            if ($productId <= 0 || $quantity <= 0) {
                throw ValidationException::withMessages([
                    'items' => 'Each cart item needs a valid product and quantity.',
                ]);
            }

            $grouped[$productId] = ($grouped[$productId] ?? 0) + $quantity;
        }

        $normalized = [];
        foreach ($grouped as $productId => $quantity) {
            $normalized[] = [
                'product_id' => (int) $productId,
                'quantity' => (int) $quantity,
            ];
        }

        return $normalized;
    }

    /**
     * @return list<array{batch_id:int|null, quantity:int, unit_cost:float}>
     */
    private function allocateFifo(int $productId, int $branchId, int $quantity, float $fallbackCost): array
    {
        $remaining = $quantity;
        $allocations = [];

        $batches = ProductBatch::query()
            ->where('product_id', $productId)
            ->where('branch_id', $branchId)
            ->where('quantity_remaining', '>', 0)
            ->orderBy('date_received')
            ->orderBy('batch_id')
            ->lockForUpdate()
            ->get();

        foreach ($batches as $batch) {
            if ($remaining <= 0) {
                break;
            }

            $take = min((int) $batch->quantity_remaining, $remaining);
            if ($take <= 0) {
                continue;
            }

            $allocations[] = [
                'batch_id' => (int) $batch->batch_id,
                'quantity' => $take,
                'unit_cost' => (float) $batch->unit_cost,
            ];

            $remaining -= $take;
        }

        if ($remaining > 0) {
            // Fallback when inventory exists without matching batch rows.
            $allocations[] = [
                'batch_id' => null,
                'quantity' => $remaining,
                'unit_cost' => $fallbackCost,
            ];
        }

        if (count($allocations) === 0) {
            throw new RuntimeException('Unable to allocate stock for product '.$productId);
        }

        return $allocations;
    }

    private function generateReceiptNumber(int $branchId): string
    {
        do {
            $receipt = sprintf(
                'RPL-B%d-%s-%s',
                $branchId,
                now()->format('Ymd'),
                strtoupper(substr(bin2hex(random_bytes(3)), 0, 6))
            );
        } while (SalesTransaction::query()->where('receipt_number', $receipt)->exists());

        return $receipt;
    }

    private function maybeNotifyLowStock(User $cashier, Product $product, int $quantity, int $reorderLevel): void
    {
        if ($reorderLevel <= 0 || $quantity > $reorderLevel) {
            return;
        }

        Notification::create([
            'user_id' => $cashier->user_id,
            'type' => 'low_stock',
            'message' => "{$product->name} is low on stock ({$quantity} left).",
            'is_read' => false,
            'date_sent' => now(),
        ]);
    }
}
