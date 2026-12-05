<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\JournalEntryLine;
use App\Services\AccountingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LedgerController extends Controller
{
    public function index(Request $request, AccountingService $accounting): View
    {
        $accounts = Account::orderBy('account_code')->get();
        $accountId = $request->integer('account_id') ?: ($accounts->first()?->account_id);
        $account = $accounts->firstWhere('account_id', $accountId);

        $ledgerRows = collect();
        $endingBalance = 0.0;
        $openingBalance = 0.0;

        if ($account) {
            $from = $request->query('from');
            $to = $request->query('to');
            $isCreditNormal = strtolower((string) $account->normal_balance) === 'credit';

            if ($from) {
                $openingBalance = $accounting->balanceAsOf(
                    (string) $account->account_code,
                    Carbon::parse($from)->subDay()->toDateString()
                );
            }

            $lines = JournalEntryLine::query()
                ->with(['entry', 'account'])
                ->where('account_id', $account->account_id)
                ->when($from, fn ($q) => $q->whereHas('entry', fn ($e) => $e->whereDate('entry_date', '>=', $from)))
                ->when($to, fn ($q) => $q->whereHas('entry', fn ($e) => $e->whereDate('entry_date', '<=', $to)))
                ->get()
                ->sortBy([
                    fn ($a, $b) => $a->entry->entry_date <=> $b->entry->entry_date,
                    fn ($a, $b) => $a->line_id <=> $b->line_id,
                ]);

            $running = $openingBalance;

            if ($from) {
                $ledgerRows->push([
                    'date' => Carbon::parse($from)->subDay(),
                    'entry_number' => '—',
                    'description' => 'Balance forward',
                    'debit' => 0.0,
                    'credit' => 0.0,
                    'balance' => $openingBalance,
                    'is_opening' => true,
                ]);
            }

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
                    'is_opening' => false,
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
            'openingBalance' => $openingBalance,
            'filters' => $request->only(['account_id', 'from', 'to']),
            'company' => config('company'),
        ]);
    }
}
