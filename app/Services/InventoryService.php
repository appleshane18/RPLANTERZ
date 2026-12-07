<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Branch;
use App\Models\Inventory;
use App\Models\InventoryAdjustment;
use App\Models\Notification;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\StockTransfer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function upsertProduct(User $user, array $payload): Product
    {
        $branchId = (int) ($payload['branch_id'] ?? $user->branch_id ?? 0);
        if ($branchId <= 0) {
            throw ValidationException::withMessages([
                'branch_id' => 'Select a branch for inventory.',
            ]);
        }

        if (! Branch::query()->whereKey($branchId)->exists()) {
            throw ValidationException::withMessages([
                'branch_id' => 'Selected branch was not found.',
            ]);
        }

        return DB::transaction(function () use ($user, $payload, $branchId) {
            $cost = round((float) ($payload['cost_price'] ?? 0), 2);
            $method = $payload['pricing_method'] ?? 'markup';
            $markup = round((float) ($payload['markup_percentage'] ?? 0), 2);

            if ($method === 'markup') {
                $selling = round($cost * (1 + ($markup / 100)), 2);
            } else {
                $selling = round((float) ($payload['selling_price'] ?? $cost), 2);
                $markup = $cost > 0 ? round((($selling - $cost) / $cost) * 100, 2) : 0;
            }

            $barcode = trim((string) ($payload['barcode'] ?? ''));
            if ($barcode === '') {
                $barcode = $this->generateBarcode();
            }

            $attributes = [
                'name' => trim((string) $payload['name']),
                'category' => trim((string) $payload['category']),
                'description' => $payload['description'] ?? null,
                'unit_of_measure' => trim((string) ($payload['unit_of_measure'] ?? 'unit')),
                'cost_price' => $cost,
                'selling_price' => $selling,
                'markup_percentage' => $markup,
                'barcode' => $barcode,
            ];

            if (! empty($payload['product_id'])) {
                $product = Product::query()->whereKey($payload['product_id'])->lockForUpdate()->firstOrFail();
                $product->update($attributes);
            } else {
                $product = Product::create($attributes);
            }

            $inventory = $this->lockInventory((int) $product->product_id, $branchId, true);
            $reorder = (int) ($payload['reorder_level'] ?? $inventory->reorder_level ?? 10);
            $inventory->reorder_level = max($reorder, 0);

            $initialQty = (int) ($payload['initial_quantity'] ?? 0);
            if (empty($payload['product_id']) && $initialQty > 0) {
                $inventory->quantity = (int) $inventory->quantity + $initialQty;
                ProductBatch::create([
                    'product_id' => $product->product_id,
                    'branch_id' => $branchId,
                    'batch_name' => 'OPEN-'.$product->product_id.'-'.now()->format('Ymd'),
                    'supplier_name' => 'Opening Stock',
                    'quantity_received' => $initialQty,
                    'quantity_remaining' => $initialQty,
                    'unit_cost' => $cost,
                    'date_received' => now()->toDateString(),
                    'expiry_date' => null,
                ]);
            }

            $inventory->last_updated = now();
            $inventory->save();

            $this->log(
                $user,
                (empty($payload['product_id']) ? 'Created' : 'Updated').' product '.$product->name,
                'products'
            );

            return $product->fresh();
        });
    }

    public function receivePurchase(User $checker, array $payload): ProductBatch
    {
        $this->assertBranch($checker);

        $data = $this->validatedPurchase($payload);

        return DB::transaction(function () use ($checker, $data) {
            $branchId = (int) $checker->branch_id;
            $product = Product::query()->whereKey($data['product_id'])->lockForUpdate()->firstOrFail();

            $batch = ProductBatch::create([
                'product_id' => $product->product_id,
                'branch_id' => $branchId,
                'batch_name' => $data['batch_name'],
                'supplier_name' => $data['supplier_name'],
                'payment_method' => $data['payment_method'],
                'quantity_received' => $data['quantity'],
                'quantity_remaining' => $data['quantity'],
                'unit_cost' => $data['unit_cost'],
                'date_received' => $data['date_received'],
                'expiry_date' => $data['expiry_date'],
            ]);

            $inventory = $this->lockInventory((int) $product->product_id, $branchId, true);
            $inventory->quantity = (int) $inventory->quantity + $data['quantity'];
            $inventory->last_updated = now();
            $inventory->save();

            if (abs($data['unit_cost'] - (float) $product->cost_price) > 0.0001) {
                $product->cost_price = $data['unit_cost'];

                $mode = $data['price_update_mode'] ?? 'keep';
                if ($mode === 'markup') {
                    $markup = (float) ($product->markup_percentage ?: 0);
                    $product->selling_price = round($data['unit_cost'] * (1 + ($markup / 100)), 2);
                } elseif ($mode === 'manual') {
                    $product->selling_price = round((float) ($data['new_selling_price'] ?? $product->selling_price), 2);
                    if ($data['unit_cost'] > 0) {
                        $product->markup_percentage = round(
                            (((float) $product->selling_price - $data['unit_cost']) / $data['unit_cost']) * 100,
                            2
                        );
                    }
                }

                $product->save();
            }

            app(AccountingService::class)->postPurchase($batch);

            $this->log($checker, 'Received supplier purchase '.$batch->batch_name.' for '.$product->name, 'purchases');
            $this->notify($checker, 'purchase_received', "Stock received: {$product->name} (+{$data['quantity']}).");

            return $batch->load(['product', 'branch']);
        });
    }

    public function adjustStock(User $checker, array $payload): InventoryAdjustment
    {
        $this->assertBranch($checker);

        $quantity = (int) ($payload['quantity'] ?? 0);
        $reason = strtolower((string) ($payload['reason'] ?? ''));
        $productId = (int) ($payload['product_id'] ?? 0);

        if ($productId <= 0 || $quantity <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Product and positive quantity are required.',
            ]);
        }

        if (! in_array($reason, ['expired', 'spilled', 'damaged'], true)) {
            throw ValidationException::withMessages([
                'reason' => 'Reason must be expired, spilled, or damaged.',
            ]);
        }

        return DB::transaction(function () use ($checker, $productId, $quantity, $reason, $payload) {
            $branchId = (int) $checker->branch_id;
            $product = Product::query()->whereKey($productId)->lockForUpdate()->firstOrFail();
            $inventory = $this->lockInventory($productId, $branchId, false);

            if ((int) $inventory->quantity < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Insufficient stock for {$product->name}. Available: {$inventory->quantity}.",
                ]);
            }

            $allocations = $this->consumeBatches($productId, $branchId, $quantity, (float) $product->cost_price);
            $lossValue = collect($allocations)->sum(fn ($row) => $row['quantity'] * $row['unit_cost']);
            $primaryBatchId = $allocations[0]['batch_id'] ?? null;

            $inventory->quantity = (int) $inventory->quantity - $quantity;
            $inventory->last_updated = now();
            $inventory->save();

            $adjustment = InventoryAdjustment::create([
                'product_id' => $productId,
                'branch_id' => $branchId,
                'batch_id' => $primaryBatchId,
                'adjusted_by' => $checker->user_id,
                'quantity' => $quantity,
                'loss_value' => round($lossValue, 2),
                'reason' => $reason,
                'adjustment_date' => $payload['adjustment_date'] ?? now()->toDateString(),
            ]);

            $this->log($checker, "Adjusted {$product->name} (-{$quantity}) reason: {$reason}", 'adjustments');
            $this->notify($checker, 'stock_adjustment', "Stock adjusted for {$product->name}: -{$quantity} ({$reason}).");
            $this->maybeNotifyLowStock($checker, $product, (int) $inventory->quantity, (int) $inventory->reorder_level);

            app(AccountingService::class)->postAdjustment($adjustment);

            return $adjustment->load(['product', 'batch', 'adjustedBy']);
        });
    }

    public function createTransfer(User $checker, array $payload): StockTransfer
    {
        $this->assertBranch($checker);

        $productId = (int) ($payload['product_id'] ?? 0);
        $destinationBranchId = (int) ($payload['destination_branch_id'] ?? 0);
        $quantity = (int) ($payload['quantity'] ?? 0);
        $sourceBranchId = (int) $checker->branch_id;

        if ($productId <= 0 || $quantity <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Product and positive quantity are required.',
            ]);
        }

        if ($destinationBranchId <= 0 || $destinationBranchId === $sourceBranchId) {
            throw ValidationException::withMessages([
                'destination_branch_id' => 'Choose a different destination branch.',
            ]);
        }

        if (! Branch::query()->whereKey($destinationBranchId)->exists()) {
            throw ValidationException::withMessages([
                'destination_branch_id' => 'Destination branch was not found.',
            ]);
        }

        return DB::transaction(function () use ($checker, $productId, $destinationBranchId, $quantity, $sourceBranchId) {
            $product = Product::query()->whereKey($productId)->lockForUpdate()->firstOrFail();
            $inventory = $this->lockInventory($productId, $sourceBranchId, false);

            if ((int) $inventory->quantity < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Insufficient stock to transfer. Available: {$inventory->quantity}.",
                ]);
            }

            $this->consumeBatches($productId, $sourceBranchId, $quantity, (float) $product->cost_price);

            $inventory->quantity = (int) $inventory->quantity - $quantity;
            $inventory->last_updated = now();
            $inventory->save();

            $transfer = StockTransfer::create([
                'product_id' => $productId,
                'source_branch_id' => $sourceBranchId,
                'destination_branch_id' => $destinationBranchId,
                'requested_by' => $checker->user_id,
                'received_by' => null,
                'quantity_sent' => $quantity,
                'quantity_received' => null,
                'discrepancy_quantity' => 0,
                'discrepancy_reason' => null,
                'status' => 'pending',
                'transfer_date' => now(),
                'received_date' => null,
            ]);

            $this->log($checker, "Created transfer {$transfer->referenceCode()} for {$product->name}", 'transfers');

            User::query()
                ->where('branch_id', $destinationBranchId)
                ->where('role', 'checker')
                ->where('status', 'active')
                ->get()
                ->each(function (User $destinationChecker) use ($product, $quantity, $transfer) {
                    $this->notify(
                        $destinationChecker,
                        'transfer_incoming',
                        "Incoming transfer {$transfer->referenceCode()}: {$product->name} x{$quantity}."
                    );
                });

            $this->maybeNotifyLowStock($checker, $product, (int) $inventory->quantity, (int) $inventory->reorder_level);

            return $transfer->load(['product', 'sourceBranch', 'destinationBranch', 'requestedBy']);
        });
    }

    public function receiveTransfer(User $checker, StockTransfer $transfer, array $payload): StockTransfer
    {
        $this->assertBranch($checker);

        if ($transfer->status !== 'pending') {
            throw ValidationException::withMessages([
                'transfer' => 'This transfer was already completed.',
            ]);
        }

        if ((int) $transfer->destination_branch_id !== (int) $checker->branch_id) {
            throw ValidationException::withMessages([
                'transfer' => 'You can only receive transfers for your branch.',
            ]);
        }

        $quantityReceived = (int) ($payload['quantity_received'] ?? $transfer->quantity_sent);
        if ($quantityReceived < 0) {
            throw ValidationException::withMessages([
                'quantity_received' => 'Received quantity cannot be negative.',
            ]);
        }

        if ($quantityReceived > (int) $transfer->quantity_sent) {
            throw ValidationException::withMessages([
                'quantity_received' => 'Received quantity cannot exceed quantity sent.',
            ]);
        }

        $discrepancy = (int) $transfer->quantity_sent - $quantityReceived;
        $reason = $payload['discrepancy_reason'] ?? null;

        if ($discrepancy > 0 && blank($reason)) {
            throw ValidationException::withMessages([
                'discrepancy_reason' => 'Provide a discrepancy reason when received qty is less than sent.',
            ]);
        }

        return DB::transaction(function () use ($checker, $transfer, $quantityReceived, $discrepancy, $reason) {
            $product = Product::query()->whereKey($transfer->product_id)->lockForUpdate()->firstOrFail();

            if ($quantityReceived > 0) {
                $inventory = $this->lockInventory((int) $product->product_id, (int) $checker->branch_id, true);
                $inventory->quantity = (int) $inventory->quantity + $quantityReceived;
                $inventory->last_updated = now();
                $inventory->save();

                ProductBatch::create([
                    'product_id' => $product->product_id,
                    'branch_id' => $checker->branch_id,
                    'batch_name' => $transfer->referenceCode(),
                    'supplier_name' => 'Stock Transfer',
                    'quantity_received' => $quantityReceived,
                    'quantity_remaining' => $quantityReceived,
                    'unit_cost' => $product->cost_price,
                    'date_received' => now()->toDateString(),
                    'expiry_date' => null,
                ]);
            }

            $transfer->update([
                'received_by' => $checker->user_id,
                'quantity_received' => $quantityReceived,
                'discrepancy_quantity' => $discrepancy,
                'discrepancy_reason' => $discrepancy > 0 ? $reason : null,
                'status' => 'completed',
                'received_date' => now(),
            ]);

            $this->log($checker, "Received transfer {$transfer->referenceCode()}", 'transfers');
            $this->notify(
                $checker,
                'transfer_received',
                "Transfer {$transfer->referenceCode()} completed. Received {$quantityReceived}."
            );

            if ($discrepancy > 0) {
                User::query()
                    ->where('role', 'owner')
                    ->where('status', 'active')
                    ->get()
                    ->each(function (User $owner) use ($transfer, $discrepancy, $reason) {
                        $this->notify(
                            $owner,
                            'transfer_discrepancy',
                            "Transfer {$transfer->referenceCode()} short by {$discrepancy}. Reason: {$reason}"
                        );
                    });
            }

            return $transfer->fresh()->load(['product', 'sourceBranch', 'destinationBranch', 'requestedBy', 'receivedBy']);
        });
    }

    private function validatedPurchase(array $payload): array
    {
        $productId = (int) ($payload['product_id'] ?? 0);
        $quantity = (int) ($payload['quantity'] ?? 0);
        $unitCost = round((float) ($payload['unit_cost'] ?? 0), 2);
        $supplier = trim((string) ($payload['supplier_name'] ?? ''));
        $batchName = trim((string) ($payload['batch_name'] ?? ''));

        if ($productId <= 0 || $quantity <= 0 || $unitCost < 0 || $supplier === '') {
            throw ValidationException::withMessages([
                'product_id' => 'Product, supplier, quantity, and unit cost are required.',
            ]);
        }

        if ($batchName === '') {
            $batchName = 'PO-'.now()->format('Ymd-His');
        }

        $paymentMethod = strtolower(trim((string) ($payload['payment_method'] ?? 'cash')));
        if (! in_array($paymentMethod, ['cash', 'credit'], true)) {
            throw ValidationException::withMessages([
                'payment_method' => 'Payment method must be cash or credit.',
            ]);
        }

        $expiry = $payload['expiry_date'] ?? null;
        if ($expiry === '') {
            $expiry = null;
        }

        return [
            'product_id' => $productId,
            'quantity' => $quantity,
            'unit_cost' => $unitCost,
            'supplier_name' => $supplier,
            'batch_name' => $batchName,
            'payment_method' => $paymentMethod,
            'date_received' => $payload['date_received'] ?? now()->toDateString(),
            'expiry_date' => $expiry,
            'price_update_mode' => $payload['price_update_mode'] ?? 'keep',
            'new_selling_price' => isset($payload['new_selling_price'])
                ? round((float) $payload['new_selling_price'], 2)
                : null,
        ];
    }

    private function generateBarcode(): string
    {
        do {
            // Build a valid EAN-13 so printed labels scan reliably from camera/photos.
            $body = '480'.str_pad((string) random_int(0, 999999999), 9, '0', STR_PAD_LEFT);
            $barcode = $body.$this->ean13CheckDigit($body);
        } while (Product::query()->where('barcode', $barcode)->exists());

        return $barcode;
    }

    private function ean13CheckDigit(string $twelveDigits): string
    {
        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $digit = (int) $twelveDigits[$i];
            $sum += ($i % 2 === 0) ? $digit : $digit * 3;
        }

        return (string) ((10 - ($sum % 10)) % 10);
    }

    private function assertBranch(User $checker): void
    {
        if (! $checker->branch_id) {
            throw ValidationException::withMessages([
                'branch' => 'Checker account has no assigned branch.',
            ]);
        }
    }

    private function lockInventory(int $productId, int $branchId, bool $createIfMissing): Inventory
    {
        $inventory = Inventory::query()
            ->where('product_id', $productId)
            ->where('branch_id', $branchId)
            ->lockForUpdate()
            ->first();

        if ($inventory) {
            return $inventory;
        }

        if (! $createIfMissing) {
            throw ValidationException::withMessages([
                'product_id' => 'No inventory record found for this product at your branch.',
            ]);
        }

        return Inventory::create([
            'product_id' => $productId,
            'branch_id' => $branchId,
            'quantity' => 0,
            'reorder_level' => 10,
            'last_updated' => now(),
        ]);
    }

    /**
     * @return list<array{batch_id:int|null, quantity:int, unit_cost:float}>
     */
    private function consumeBatches(int $productId, int $branchId, int $quantity, float $fallbackCost): array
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

            $batch->quantity_remaining = (int) $batch->quantity_remaining - $take;
            $batch->save();

            $allocations[] = [
                'batch_id' => (int) $batch->batch_id,
                'quantity' => $take,
                'unit_cost' => (float) $batch->unit_cost,
            ];

            $remaining -= $take;
        }

        if ($remaining > 0) {
            $allocations[] = [
                'batch_id' => null,
                'quantity' => $remaining,
                'unit_cost' => $fallbackCost,
            ];
        }

        return $allocations;
    }

    private function maybeNotifyLowStock(User $user, Product $product, int $quantity, int $reorderLevel): void
    {
        if ($reorderLevel <= 0 || $quantity > $reorderLevel) {
            return;
        }

        $this->notify($user, 'low_stock', "{$product->name} is low on stock ({$quantity} left).");
    }

    private function notify(User $user, string $type, string $message): void
    {
        Notification::create([
            'user_id' => $user->user_id,
            'type' => $type,
            'message' => $message,
            'is_read' => false,
            'date_sent' => now(),
        ]);
    }

    private function log(User $user, string $action, string $module): void
    {
        ActivityLog::create([
            'user_id' => $user->user_id,
            'action' => $action,
            'module' => $module,
            'timestamp' => now(),
        ]);
    }
}
