<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Expense;
use App\Models\Inventory;
use App\Models\ProductBatch;
use App\Models\Refund;
use App\Models\SalesItem;
use App\Models\SalesTransaction;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BirReportService
{
    /**
     * @return array<string, mixed>
     */
    public function build(?string $from = null, ?string $to = null, ?int $branchId = null): array
    {
        $from = $from ?: now()->startOfQuarter()->toDateString();
        $to = $to ?: now()->toDateString();
        $company = config('company');

        $salesQuery = SalesTransaction::query()
            ->with(['branch', 'cashier', 'receivable'])
            ->whereBetween('transaction_date', [$from.' 00:00:00', $to.' 23:59:59'])
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId));

        $grossSales = round((float) (clone $salesQuery)->sum('total_amount'), 2);
        $salesDiscounts = round((float) (clone $salesQuery)->sum('discount_amount'), 2);

        $saleIds = (clone $salesQuery)->pluck('transaction_id');
        $cogs = round((float) SalesItem::query()
            ->whereIn('transaction_id', $saleIds)
            ->selectRaw('COALESCE(SUM(quantity * unit_cost_fifo), 0) as total')
            ->value('total'), 2);

        $refundsQuery = Refund::query()
            ->whereBetween('refund_date', [$from, $to])
            ->where('is_approved', true)
            ->when($branchId, function ($q) use ($branchId) {
                $q->whereHas('transaction', fn ($s) => $s->where('branch_id', $branchId));
            });

        $salesReturns = round((float) (clone $refundsQuery)->sum('total_refund_amount'), 2);
        $netReceipts = round(max($grossSales - $salesReturns, 0), 2);

        $expensesByCategory = Expense::query()
            ->where('is_voided', false)
            ->whereBetween('expense_date', [$from, $to])
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->get()
            ->groupBy(fn ($e) => $e->category ?: 'Other')
            ->map(fn ($rows) => round((float) $rows->sum('amount'), 2));

        $expenses = round((float) $expensesByCategory->sum(), 2);
        $grossIncome = round($netReceipts - $cogs, 2);
        $taxableIncome = round($grossIncome - $expenses, 2);

        $percentageRate = (float) ($company['percentage_tax_rate'] ?? 0.03);
        $percentageTaxBase = $netReceipts;
        $percentageTax = round($percentageTaxBase * $percentageRate, 2);

        $fromCarbon = Carbon::parse($from);
        $quarter = (int) ceil($fromCarbon->month / 3);
        $taxYear = (int) $fromCarbon->year;

        $salesBook = (clone $salesQuery)
            ->orderBy('transaction_date')
            ->orderBy('transaction_id')
            ->get()
            ->map(function (SalesTransaction $sale) {
                return [
                    'date' => optional($sale->transaction_date)->format('Y-m-d'),
                    'date_display' => optional($sale->transaction_date)->format('M d, Y'),
                    'receipt_number' => $sale->receipt_number,
                    'branch' => $sale->branch?->branch_name,
                    'cashier' => $sale->cashier?->name,
                    'customer' => $sale->receivable?->customer_name ?: 'Walk-in / Cash',
                    'payment_method' => ucfirst((string) $sale->payment_method),
                    'subtotal' => (float) $sale->subtotal_amount,
                    'discount' => (float) $sale->discount_amount,
                    'gross_sales' => (float) $sale->total_amount,
                ];
            });

        $inventoryRows = Inventory::query()
            ->with(['product', 'branch'])
            ->where('quantity', '>', 0)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->get();

        $productIds = $inventoryRows->pluck('product_id')->unique()->values();
        $branchIds = $inventoryRows->pluck('branch_id')->unique()->values();
        $batches = ProductBatch::query()
            ->whereIn('product_id', $productIds)
            ->whereIn('branch_id', $branchIds)
            ->where('quantity_remaining', '>', 0)
            ->orderBy('date_received')
            ->orderBy('batch_id')
            ->get(['product_id', 'branch_id', 'quantity_remaining', 'unit_cost'])
            ->groupBy(fn ($batch) => $batch->product_id.':'.$batch->branch_id);

        $inventoryList = $inventoryRows
            ->map(function (Inventory $row) use ($batches) {
                $qty = (int) $row->quantity;
                $batchCost = $batches->get($row->product_id.':'.$row->branch_id, collect());

                if ($batchCost->isNotEmpty()) {
                    $remaining = $qty;
                    $totalCost = 0.0;
                    foreach ($batchCost as $batch) {
                        if ($remaining <= 0) {
                            break;
                        }
                        $take = min($remaining, (int) $batch->quantity_remaining);
                        $totalCost += $take * (float) $batch->unit_cost;
                        $remaining -= $take;
                    }
                    if ($remaining > 0) {
                        $fallback = (float) ($row->product?->cost_price ?? 0);
                        $totalCost += $remaining * $fallback;
                    }
                    $unitCost = $qty > 0 ? round($totalCost / $qty, 2) : 0.0;
                    $lineTotal = round($totalCost, 2);
                } else {
                    $unitCost = (float) ($row->product?->cost_price ?? 0);
                    $lineTotal = round($qty * $unitCost, 2);
                }

                return [
                    'product' => $row->product?->name,
                    'description' => $row->product?->description ?: ($row->product?->unit_of_measure ?: '—'),
                    'unit' => $row->product?->unit_of_measure ?: 'unit',
                    'barcode' => $row->product?->barcode,
                    'branch' => $row->branch?->branch_name,
                    'quantity' => $qty,
                    'unit_cost' => $unitCost,
                    'total_cost' => $lineTotal,
                ];
            })
            ->sortBy(['branch', 'product'])
            ->values();

        return [
            'from' => $from,
            'to' => $to,
            'branchId' => $branchId,
            'branch' => $branchId ? Branch::query()->find($branchId) : null,
            'company' => $company,
            'grossSales' => $grossSales,
            'salesDiscounts' => $salesDiscounts,
            'salesReturns' => $salesReturns,
            'netReceipts' => $netReceipts,
            'cogs' => $cogs,
            'expenses' => $expenses,
            'expensesByCategory' => $expensesByCategory,
            'grossIncome' => $grossIncome,
            'taxableIncome' => $taxableIncome,
            'percentageTaxBase' => $percentageTaxBase,
            'percentageTax' => $percentageTax,
            'percentageRate' => $percentageRate,
            'percentageTaxAtc' => $company['percentage_tax_atc'] ?? 'PT 010',
            'quarter' => $quarter,
            'taxYear' => $taxYear,
            'salesBook' => $salesBook,
            'inventoryList' => $inventoryList,
            'inventoryTotal' => round($inventoryList->sum('total_cost'), 2),
        ];
    }
}
