<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\SalesItem;
use App\Models\SalesTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function dailyGrossProfit(Request $request): View
    {
        $user = $request->user()->loadMissing('branch');
        $date = $request->string('date')->toString() ?: now()->toDateString();

        $salesQuery = SalesTransaction::query()
            ->where('branch_id', $user->branch_id)
            ->where('cashier_id', $user->user_id)
            ->whereDate('transaction_date', $date);

        $salesCount = (clone $salesQuery)->count();
        $grossSales = (float) (clone $salesQuery)->sum('total_amount');

        $cogs = (float) SalesItem::query()
            ->whereHas('transaction', function ($query) use ($user, $date) {
                $query->where('branch_id', $user->branch_id)
                    ->where('cashier_id', $user->user_id)
                    ->whereDate('transaction_date', $date);
            })
            ->sum(DB::raw('unit_cost_fifo * quantity'));

        $expenses = (float) Expense::query()
            ->where('branch_id', $user->branch_id)
            ->where('encoded_by', $user->user_id)
            ->whereDate('expense_date', $date)
            ->where('is_voided', false)
            ->sum('amount');

        $grossProfit = $grossSales - $cogs;
        $netProfit = $grossProfit - $expenses;

        $sales = $salesQuery
            ->with('items.product')
            ->orderByDesc('transaction_date')
            ->get();

        return view('cashier.daily-gross-profit', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'date' => $date,
            'salesCount' => $salesCount,
            'grossSales' => $grossSales,
            'cogs' => $cogs,
            'expenses' => $expenses,
            'grossProfit' => $grossProfit,
            'netProfit' => $netProfit,
            'sales' => $sales,
            'active' => 'daily-gross-profit',
        ]);
    }
}
