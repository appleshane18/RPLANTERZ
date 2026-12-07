<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\AccountingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FinancialStatementController extends Controller
{
    /** @var array<string, array{title: string, short: string, description: string, icon: string, tile: string}> */
    public const STATEMENTS = [
        'income-statement' => [
            'title' => 'Income Statement',
            'short' => 'Profit & Loss',
            'description' => 'Statement of operations for the selected period (PFRS for SMEs style).',
            'icon' => 'trending-up',
            'tile' => 'tile-green',
        ],
        'balance-sheet' => [
            'title' => 'Balance Sheet',
            'short' => 'Statement of Financial Position',
            'description' => 'Assets, liabilities, and equity as of the period end date.',
            'icon' => 'landmark',
            'tile' => 'tile-violet',
        ],
        'statement-of-equity' => [
            'title' => 'Statement of Changes in Equity',
            'short' => 'Owner Equity',
            'description' => 'Beginning equity, contributions, net income, drawings, and ending equity.',
            'icon' => 'users',
            'tile' => 'tile-sky',
        ],
        'cash-flow' => [
            'title' => 'Statement of Cash Flows',
            'short' => 'Cash Flow',
            'description' => 'Indirect-method cash flows reconciling to ending cash.',
            'icon' => 'banknote',
            'tile' => 'tile-teal',
        ],
    ];

    public function index(Request $request, AccountingService $accounting): View
    {
        $payload = $this->buildPayload($request, $accounting);

        return view('owner.financial-statements.index', array_merge($payload, [
            'active' => 'statements',
            'statements' => self::STATEMENTS,
            'company' => config('company'),
        ]));
    }

    public function show(Request $request, string $type, AccountingService $accounting): View
    {
        if (! array_key_exists($type, self::STATEMENTS)) {
            throw new NotFoundHttpException('Unknown financial statement.');
        }

        $payload = $this->buildPayload($request, $accounting);

        return view('owner.financial-statements.show', array_merge($payload, [
            'active' => 'statements',
            'type' => $type,
            'meta' => self::STATEMENTS[$type],
            'statements' => self::STATEMENTS,
            'company' => config('company'),
        ]));
    }

    /**
     * @return array<string, mixed>
     */
    private function buildPayload(Request $request, AccountingService $accounting): array
    {
        $from = $request->query('from', now()->startOfMonth()->toDateString());
        $to = $request->query('to', now()->toDateString());
        $openingDate = Carbon::parse($from)->subDay()->toDateString();

        // 3 Azure round-trips instead of dozens of per-account queries.
        $closingMap = $accounting->balanceMapFromTrial($accounting->trialBalance($to, true));
        $openingMap = $accounting->balanceMapFromTrial($accounting->trialBalance($openingDate, true));
        $periodCodes = ['4010', '4020', '5010', '5020', '6010', '6020', '6030', '6040', '6050', '6090', '3010', '3020'];
        $period = $accounting->periodActivityByCode($periodCodes, $from, $to);

        $bal = fn (array $map, string $code): float => (float) ($map[$code] ?? 0);
        $act = fn (string $code): array => $period[$code] ?? ['debit' => 0.0, 'credit' => 0.0, 'net' => 0.0];

        // --- Income statement ---
        $grossSales = round($act('4010')['credit'] - $act('4010')['debit'], 2);
        $salesReturns = round($act('4020')['debit'] - $act('4020')['credit'], 2);
        $netSales = round($grossSales - $salesReturns, 2);
        $cogs = round($act('5010')['debit'] - $act('5010')['credit'], 2);
        $inventoryLoss = round($act('5020')['debit'] - $act('5020')['credit'], 2);
        $grossProfit = round($netSales - $cogs - $inventoryLoss, 2);

        $opexCodes = [
            '6010' => 'Salaries expense',
            '6020' => 'Utilities expense',
            '6030' => 'Rent expense',
            '6040' => 'Depreciation expense',
            '6050' => 'Interest expense',
            '6090' => 'Other operating expenses',
        ];
        $opexLines = [];
        $operatingExpenses = 0.0;
        foreach ($opexCodes as $code => $label) {
            $amount = round($act($code)['debit'] - $act($code)['credit'], 2);
            if (abs($amount) > 0.0001) {
                $opexLines[] = ['code' => $code, 'label' => $label, 'amount' => $amount];
            }
            $operatingExpenses += $amount;
        }
        $operatingExpenses = round($operatingExpenses, 2);
        $netIncome = round($grossProfit - $operatingExpenses, 2);

        // --- Balance sheet ---
        $cash = $bal($closingMap, '1010');
        $ar = $bal($closingMap, '1020');
        $inventory = $bal($closingMap, '1030');
        $ppeGross = $accounting->sumFromMap(['1110', '1120', '1130', '1140'], $closingMap);
        $accumDep = $bal($closingMap, '1190');
        $ppeNet = round($ppeGross - $accumDep, 2);
        $totalAssets = round($cash + $ar + $inventory + $ppeNet, 2);

        $loansPayable = $bal($closingMap, '2010');
        $accountsPayable = $bal($closingMap, '2020');
        $totalLiabilities = round($loansPayable + $accountsPayable, 2);

        $equityCapital = $bal($closingMap, '3010');
        $equityDrawings = $bal($closingMap, '3020');
        $salesToDate = $bal($closingMap, '4010');
        $returnsToDate = $bal($closingMap, '4020');
        $cogsToDate = $bal($closingMap, '5010');
        $lossToDate = $bal($closingMap, '5020');
        $opexToDate = $accounting->sumFromMap(['6010', '6020', '6030', '6040', '6050', '6090'], $closingMap);
        $currentEarnings = $netIncome;
        $priorEarnings = max(0, round(
            ($salesToDate - $returnsToDate - $cogsToDate - $lossToDate - $opexToDate) - $netIncome,
            2
        ));
        $totalEquity = round($equityCapital - $equityDrawings + $priorEarnings + $currentEarnings, 2);
        $impliedEquity = round($totalAssets - $totalLiabilities, 2);
        if (abs($impliedEquity - $totalEquity) > 0.05) {
            $priorEarnings = round($impliedEquity - ($equityCapital - $equityDrawings + $currentEarnings), 2);
            $totalEquity = $impliedEquity;
        }

        $openAssets = round(
            $accounting->sumFromMap(['1010', '1020', '1030', '1110', '1120', '1130', '1140'], $openingMap)
            - $bal($openingMap, '1190'),
            2
        );
        $beginningEquity = round($openAssets - $bal($openingMap, '2010') - $bal($openingMap, '2020'), 2);

        $capitalContributions = round($act('3010')['credit'] - $act('3010')['debit'], 2);
        $periodWithdrawals = round($act('3020')['debit'] - $act('3020')['credit'], 2);

        // --- Cash flows ---
        $beginCash = $bal($openingMap, '1010');
        $endCash = $cash;
        $deltaAr = round($ar - $bal($openingMap, '1020'), 2);
        $deltaInv = round($inventory - $bal($openingMap, '1030'), 2);
        $deltaAp = round($accountsPayable - $bal($openingMap, '2020'), 2);
        $depreciation = (float) (collect($opexLines)->firstWhere('code', '6040')['amount'] ?? 0);
        $operatingCash = round($netIncome + $depreciation - $deltaAr - $deltaInv + $deltaAp, 2);

        $ppeIncrease = round(
            $accounting->sumFromMap(['1110', '1120', '1130', '1140'], $closingMap)
            - $accounting->sumFromMap(['1110', '1120', '1130', '1140'], $openingMap),
            2
        );
        $investingCash = round(-1 * max($ppeIncrease, 0), 2);
        $loanDelta = round($loansPayable - $bal($openingMap, '2010'), 2);
        $financingCash = round($loanDelta + $capitalContributions - $periodWithdrawals, 2);
        $netChangeCash = round($operatingCash + $investingCash + $financingCash, 2);

        return [
            'from' => $from,
            'to' => $to,
            'income' => [
                'gross_sales' => $grossSales,
                'sales_returns' => $salesReturns,
                'net_sales' => $netSales,
                'cogs' => $cogs,
                'inventory_loss' => $inventoryLoss,
                'gross_profit' => $grossProfit,
                'opex_lines' => $opexLines,
                'operating_expenses' => $operatingExpenses,
                'net_income' => $netIncome,
            ],
            'balance' => [
                'cash' => $cash,
                'ar' => $ar,
                'inventory' => $inventory,
                'ppe_gross' => $ppeGross,
                'accum_dep' => $accumDep,
                'ppe_net' => $ppeNet,
                'total_assets' => $totalAssets,
                'loans_payable' => $loansPayable,
                'accounts_payable' => $accountsPayable,
                'total_liabilities' => $totalLiabilities,
                'capital' => $equityCapital,
                'withdrawals' => $equityDrawings,
                'prior_earnings' => $priorEarnings,
                'current_earnings' => $currentEarnings,
                'total_equity' => $totalEquity,
                'liabilities_and_equity' => round($totalLiabilities + $totalEquity, 2),
            ],
            'equity' => [
                'beginning' => $beginningEquity,
                'contributions' => $capitalContributions,
                'net_income' => $netIncome,
                'withdrawals' => $periodWithdrawals,
                'ending' => $totalEquity,
            ],
            'cashFlow' => [
                'net_income' => $netIncome,
                'depreciation' => $depreciation,
                'delta_ar' => $deltaAr,
                'delta_inventory' => $deltaInv,
                'delta_ap' => $deltaAp,
                'operating' => $operatingCash,
                'investing' => $investingCash,
                'financing' => $financingCash,
                'net_change' => $netChangeCash,
                'beginning_cash' => $beginCash,
                'ending_cash' => $endCash,
                'reconciled' => abs(($beginCash + $netChangeCash) - $endCash) < 0.05,
            ],
            // Index card previews
            'preview' => [
                'income' => $netIncome,
                'assets' => $totalAssets,
                'equity' => $totalEquity,
                'cash' => $endCash,
            ],
        ];
    }
}
