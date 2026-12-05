<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrialBalanceController extends Controller
{
    public function index(Request $request, AccountingService $accounting): View
    {
        $asOf = $request->query('as_of', now()->toDateString());
        $rows = $accounting->trialBalance($asOf);

        $grouped = collect($rows)->groupBy(fn ($row) => $row['account']->account_type ?: 'Other');
        $typeOrder = ['Asset', 'Liability', 'Equity', 'Revenue', 'Expense'];
        $orderedGroups = collect($typeOrder)
            ->filter(fn ($type) => $grouped->has($type))
            ->mapWithKeys(fn ($type) => [$type => $grouped->get($type)])
            ->merge($grouped->except($typeOrder));

        $totalDebit = round(collect($rows)->sum(fn ($row) => (float) $row['debit']), 2);
        $totalCredit = round(collect($rows)->sum(fn ($row) => (float) $row['credit']), 2);

        return view('owner.trial-balance', [
            'active' => 'trial-balance',
            'rows' => $rows,
            'groups' => $orderedGroups,
            'asOf' => $asOf,
            'totalDebit' => $totalDebit,
            'totalCredit' => $totalCredit,
            'isBalanced' => abs($totalDebit - $totalCredit) < 0.05,
            'company' => config('company'),
        ]);
    }
}
