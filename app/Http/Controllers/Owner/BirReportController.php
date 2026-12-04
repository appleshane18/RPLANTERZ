<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\SalesTransaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BirReportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->query('from', now()->startOfYear()->toDateString());
        $to = $request->query('to', now()->toDateString());

        $grossSales = (float) SalesTransaction::query()
            ->whereBetween('transaction_date', [$from.' 00:00:00', $to.' 23:59:59'])
            ->sum('total_amount');

        $percentageTax = round($grossSales * 0.03, 2);

        $salesBook = SalesTransaction::query()
            ->with(['branch', 'cashier'])
            ->whereBetween('transaction_date', [$from.' 00:00:00', $to.' 23:59:59'])
            ->orderBy('transaction_date')
            ->paginate(50, ['*'], 'sales_page')
            ->withQueryString();

        $inventoryList = Inventory::query()
            ->with(['product', 'branch'])
            ->where('quantity', '>', 0)
            ->get()
            ->map(function (Inventory $row) {
                $cost = (float) ($row->product?->cost_price ?? 0);
                $qty = (int) $row->quantity;

                return [
                    'product' => $row->product?->name,
                    'branch' => $row->branch?->branch_name,
                    'quantity' => $qty,
                    'unit_cost' => $cost,
                    'total_cost' => round($qty * $cost, 2),
                ];
            })
            ->sortBy('product')
            ->values();

        $inventoryTotal = round($inventoryList->sum('total_cost'), 2);

        return view('owner.bir', [
            'active' => 'bir',
            'from' => $from,
            'to' => $to,
            'grossSales' => $grossSales,
            'percentageTax' => $percentageTax,
            'salesBook' => $salesBook,
            'inventoryList' => $inventoryList,
            'inventoryTotal' => $inventoryTotal,
        ]);
    }
}