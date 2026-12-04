<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Expense;
use App\Models\Inventory;
use App\Models\SalesItem;
use App\Models\SalesTransaction;
use Illuminate\Support\Collection;

class BirReportService
{
    /**
     * Build BIR compliance reference datasets for the requested period.
     *
     * @return array{
     *   from:string,to:string,branchId:?int,branch:?Branch,
     *   grossSales:float,cogs:float,expenses:float,grossIncome:float,taxableIncome:float,
     *   percentageTaxBase:float,percentageTax:float,percentageRate:float,
     *   salesBook:Collection,inventoryList:Collection,inventoryTotal:float
     * }
     */
    public function build(?string $from = null, ?string $to = null, ?int $branchId = null): array
    {
        $from = $from ?: now()->startOfQuarter()->toDateString();
        $to = $to ?: now()->toDateString();

        $salesQuery = SalesTransaction::query()
            ->with(['branch', 'cashier', 'receivable'])
            ->whereBetween('transaction_date', [$from.' 00:00:00', $to.' 23:59:59'])
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId));

        $grossSales = round((float) (clone $salesQuery)->sum('total_amount'), 2);

        $saleIds = (clone $salesQuery)->pluck('transaction_id');
        $cogs = round((float) SalesItem::query()
            ->whereIn('transaction_id', $saleIds)
            ->selectRaw('COALESCE(SUM(quantity * unit_cost_fifo), 0) as total')
            ->value('total'), 2);

        $expenses = round((float) Expense::query()
            ->where('is_voided', false)
            ->whereBetween('expense_date', [$from, $to])
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->sum('amount'), 2);

        $grossIncome = round($grossSales - $cogs, 2);
        $taxableIncome = round($grossIncome - $expenses, 2);

        $percentageRate = 0.03;
        $percentageTax = round($grossSales * $percentageRate, 2);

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
                    'gross_sales' => (float) $sale->total_amount,
                ];
            });

        $inventoryList = Inventory::query()
            ->with(['product', 'branch'])
            ->where('quantity', '>', 0)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->get()
            ->map(function (Inventory $row) {
                $cost = (float) ($row->product?->cost_price ?? 0);
                $qty = (int) $row->quantity;

                return [
                    'product' => $row->product?->name,
                    'description' => $row->product?->description ?: ($row->product?->unit_of_measure ?: '—'),
                    'unit' => $row->product?->unit_of_measure ?: 'unit',
                    'barcode' => $row->product?->barcode,
                    'branch' => $row->branch?->branch_name,
                    'quantity' => $qty,
                    'unit_cost' => $cost,
                    'total_cost' => round($qty * $cost, 2),
                ];
            })
            ->sortBy(['branch', 'product'])
            ->values();

        return [
            'from' => $from,
            'to' => $to,
            'branchId' => $branchId,
            'branch' => $branchId ? Branch::query()->find($branchId) : null,
            'grossSales' => $grossSales,
            'cogs' => $cogs,
            'expenses' => $expenses,
            'grossIncome' => $grossIncome,
            'taxableIncome' => $taxableIncome,
            'percentageTaxBase' => $grossSales,
            'percentageTax' => $percentageTax,
            'percentageRate' => $percentageRate,
            'salesBook' => $salesBook,
            'inventoryList' => $inventoryList,
            'inventoryTotal' => round($inventoryList->sum('total_cost'), 2),
        ];
    }
}
