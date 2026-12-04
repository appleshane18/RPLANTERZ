<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\JournalEntryLine;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LedgerController extends Controller
{
    public function index(Request $request): View
    {
        $accounts = Account::orderBy('account_code')->get();
        $accountId = $request->integer('account_id') ?: ($accounts->first()?->account_id);
        $account = $accounts->firstWhere('account_id', $accountId);

        $ledgerRows = collect();
        $endingBalance = 0.0;

        if ($account) {
            $lines = JournalEntryLine::query()
                ->with(['entry', 'account'])
                ->where('account_id', $account->account_id)
                ->when($request->filled('from'), fn ($q) => $q->whereHas('entry', fn ($e) => $e->whereDate('entry_date', '>=', $request->query('from'))))
                ->when($request->filled('to'), fn ($q) => $q->whereHas('entry', fn ($e) => $e->whereDate('entry_date', '<=', $request->query('to'))))
                ->get()
                ->sortBy([
                    fn ($a, $b) => $a->entry->entry_date <=> $b->entry->entry_date,
                    fn ($a, $b) => $a->line_id <=> $b->line_id,
                ]);

            $running = 0.0;
            $isCreditNormal = strtolower((string) $account->normal_balance) === 'credit';

            foreach ($lines as $line) {
                $debit = (float) $line->debit;
                $credit = (float) $line->credit;
                $delta = $isCreditNormal ? ($credit - $debit) : ($debit - $credit);
                $running = round($running + $delta, 2);

                $ledgerRows->push([
                    'date' => $line->entry->entry_date,
                    'entry_number' => $line->entry->entry_number,
                    'description' => $line->entry->description,
                    'debit' => $debit,
                    'credit' => $credit,
                    'balance' => $running,
                ]);
            }

            $endingBalance = $running;
        }

        return view('owner.ledger', [
            'active' => 'ledger',
            'accounts' => $accounts,
            'account' => $account,
            'ledgerRows' => $ledgerRows,
            'endingBalance' => $endingBalance,
            'filters' => $request->only(['account_id', 'from', 'to']),
        ]);
    }
}