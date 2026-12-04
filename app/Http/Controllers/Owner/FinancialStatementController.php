<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Expense;
use App\Models\JournalEntryLine;
use App\Models\SalesTransaction;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinancialStatementController extends Controller
{
    public function index(Request $request, AccountingService $accounting): View
    {
        $from = $request->query('from', now()->startOfMonth()->toDateString());
        $to = $request->query('to', now()->toDateString());

        $accountBalances = collect($accounting->trialBalance($to))->keyBy(fn ($row) => $row['account']->account_code);

        $sumCodes = function (array $codes) use ($accountBalances): float {
            return round(collect($codes)->sum(fn ($code) => (float) ($accountBalances->get($code)['balance'] ?? 0)), 2);
        };

        $periodMovement = function (array $codes) use ($from, $to): float {
            return round(
                (float) JournalEntryLine::query()
                    ->whereIn('account_id', Account::whereIn('account_code', $codes)->pluck('account_id'))
                    ->whereHas('entry', fn ($q) => $q->whereBetween('entry_date', [$from, $to]))
                    ->selectRaw('SUM(credit - debit) as net')
                    ->value('net') * -1,
                2
            );
        };

        $salesRevenue = (float) SalesTransaction::query()
            ->whereBetween('transaction_date', [$from.' 00:00:00', $to.' 23:59:59'])
            ->sum('total_amount');

        $expensesRecorded = (float) Expense::query()
            ->where('is_voided', false)
            ->whereBetween('expense_date', [$from, $to])
            ->sum('amount');

        $revenue = max($sumCodes(['4010']) - $sumCodes(['4020']), $salesRevenue);
        $cogs = $sumCodes(['5010']);
        $grossProfit = round($revenue - $cogs, 2);

        $operatingExpenses = round(
            $sumCodes(['6010', '6020', '6030', '6040', '6050', '6090', '5020']),
            2
        );

        $netIncome = round($grossProfit - $operatingExpenses, 2);

        $assets = round(
            $sumCodes(['1010', '1020', '1030', '1110', '1120', '1130', '1140']) - $sumCodes(['1190']),
            2
        );
        $liabilities = $sumCodes(['2010']);
        $equityAccounts = $sumCodes(['3010']) - $sumCodes(['3020']);
        $totalEquity = round($equityAccounts + $netIncome, 2);

        $depreciation = $periodMovement(['6040']);
        $cashBalance = $sumCodes(['1010']);

        $cashFlow = [
            'operating' => round($netIncome + abs($depreciation) - ($periodMovement(['1020']) * -1), 2),
            'investing' => round($periodMovement(['1110', '1120', '1130', '1140']) * -1, 2),
            'financing' => round($periodMovement(['2010', '3010', '3020']) * -1, 2),
            'ending_cash' => $cashBalance,
        ];

        return view('owner.financial-statements', [
            'active' => 'statements',
            'from' => $from,
            'to' => $to,
            'income' => [
                'revenue' => $revenue,
                'cogs' => $cogs,
                'gross_profit' => $grossProfit,
                'operating_expenses' => $operatingExpenses,
                'expenses_recorded' => $expensesRecorded,
                'net_income' => $netIncome,
            ],
            'balance' => [
                'assets' => $assets,
                'liabilities' => $liabilities,
                'equity' => $totalEquity,
            ],
            'equity' => [
                'capital' => $sumCodes(['3010']),
                'withdrawals' => $sumCodes(['3020']),
                'net_income' => $netIncome,
                'total' => $totalEquity,
            ],
            'cashFlow' => $cashFlow,
        ]);
    }
}