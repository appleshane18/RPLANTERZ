<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Expense;
use App\Models\FixedAsset;
use App\Models\InventoryAdjustment;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Models\Loan;
use App\Models\LoanPayment;
use App\Models\ReceivablePayment;
use App\Models\Refund;
use App\Models\SalesTransaction;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AccountingService
{
    public function postSale(SalesTransaction $sale): ?JournalEntry
    {
        if (JournalEntry::query()->where('transaction_id', $sale->transaction_id)->exists()) {
            return null;
        }

        $sale->loadMissing('items');
        $revenue = round((float) $sale->total_amount, 2);
        $cogs = round((float) $sale->items->sum(fn ($item) => (float) $item->unit_cost_fifo * (int) $item->quantity), 2);
        $isCredit = strtolower((string) $sale->payment_method) === 'credit';

        $lines = [
            [$isCredit ? '1020' : '1010', $revenue, 0],
            ['4010', 0, $revenue],
        ];

        if ($cogs > 0) {
            $lines[] = ['5010', $cogs, 0];
            $lines[] = ['1030', 0, $cogs];
        }

        return $this->createEntry([
            'transaction_id' => $sale->transaction_id,
            'entry_date' => optional($sale->transaction_date)->toDateString() ?? now()->toDateString(),
            'description' => 'Sale '.$sale->receipt_number,
        ], $lines);
    }

    public function postExpense(Expense $expense): ?JournalEntry
    {
        if (JournalEntry::query()->where('expense_id', $expense->expense_id)->exists()) {
            return null;
        }

        $amount = round((float) $expense->amount, 2);
        $expenseCode = $this->mapExpenseCategory((string) $expense->category);

        return $this->createEntry([
            'expense_id' => $expense->expense_id,
            'entry_date' => optional($expense->expense_date)->toDateString() ?? now()->toDateString(),
            'description' => 'Expense: '.$expense->category,
        ], [
            [$expenseCode, $amount, 0],
            ['1010', 0, $amount],
        ]);
    }

    public function postAdjustment(InventoryAdjustment $adjustment): ?JournalEntry
    {
        if (JournalEntry::query()->where('adjustment_id', $adjustment->adjustment_id)->exists()) {
            return null;
        }

        $amount = round((float) ($adjustment->loss_value ?? 0), 2);
        if ($amount <= 0) {
            return null;
        }

        return $this->createEntry([
            'adjustment_id' => $adjustment->adjustment_id,
            'entry_date' => optional($adjustment->adjustment_date)->toDateString() ?? now()->toDateString(),
            'description' => 'Inventory adjustment #'.$adjustment->adjustment_id,
        ], [
            ['5020', $amount, 0],
            ['1030', 0, $amount],
        ]);
    }

    public function postRefund(Refund $refund): ?JournalEntry
    {
        if (JournalEntry::query()->where('refund_id', $refund->refund_id)->exists()) {
            return null;
        }

        $refund->loadMissing('details');
        $amount = round((float) $refund->total_refund_amount, 2);
        if ($amount <= 0) {
            return null;
        }

        $lines = [
            ['4020', $amount, 0],
            ['1010', 0, $amount],
        ];

        if (strtolower((string) $refund->return_condition) === 'resalable') {
            // Approximate inventory restoration at selling refund amount when FIFO cost unavailable.
            $lines[] = ['1030', $amount, 0];
            $lines[] = ['5010', 0, $amount];
        } else {
            $lines[] = ['5020', $amount, 0];
            $lines[] = ['1030', 0, $amount];
        }

        return $this->createEntry([
            'refund_id' => $refund->refund_id,
            'entry_date' => optional($refund->refund_date)->toDateString() ?? now()->toDateString(),
            'description' => 'Refund #'.$refund->refund_id,
        ], $lines);
    }

    public function postReceivablePayment(ReceivablePayment $payment): ?JournalEntry
    {
        if (JournalEntry::query()->where('payment_id', $payment->payment_id)->exists()) {
            return null;
        }

        $amount = round((float) $payment->amount_paid, 2);

        return $this->createEntry([
            'payment_id' => $payment->payment_id,
            'entry_date' => optional($payment->payment_date)->toDateString() ?? now()->toDateString(),
            'description' => 'AR collection #'.$payment->payment_id,
        ], [
            ['1010', $amount, 0],
            ['1020', 0, $amount],
        ]);
    }

    public function postFixedAssetAcquisition(FixedAsset $asset): ?JournalEntry
    {
        if (JournalEntry::query()->where('asset_id', $asset->asset_id)->whereNull('loan_id')->exists()) {
            // Allow depreciation entries later; acquisition is first asset-linked entry without loan.
        }

        $existing = JournalEntry::query()
            ->where('asset_id', $asset->asset_id)
            ->where('description', 'like', 'Acquire asset%')
            ->exists();

        if ($existing) {
            return null;
        }

        $amount = round((float) $asset->acquisition_cost, 2);
        $code = match (strtolower((string) $asset->category)) {
            'land' => '1110',
            'building' => '1120',
            'vehicle' => '1130',
            default => '1140',
        };

        return $this->createEntry([
            'asset_id' => $asset->asset_id,
            'entry_date' => optional($asset->acquisition_date)->toDateString() ?? now()->toDateString(),
            'description' => 'Acquire asset '.$asset->asset_name,
        ], [
            [$code, $amount, 0],
            ['1010', 0, $amount],
        ]);
    }

    public function postDepreciation(FixedAsset $asset, string $date, float $amount): ?JournalEntry
    {
        $amount = round($amount, 2);
        if ($amount <= 0) {
            return null;
        }

        return $this->createEntry([
            'asset_id' => $asset->asset_id,
            'entry_date' => $date,
            'description' => 'Depreciation '.$asset->asset_name.' '.$date,
        ], [
            ['6040', $amount, 0],
            ['1190', 0, $amount],
        ]);
    }

    public function postLoanAcquisition(Loan $loan): ?JournalEntry
    {
        if (JournalEntry::query()->where('loan_id', $loan->loan_id)->whereNull('loan_payment_id')->exists()) {
            return null;
        }

        $amount = round((float) $loan->principal_amount, 2);

        return $this->createEntry([
            'loan_id' => $loan->loan_id,
            'entry_date' => optional($loan->acquisition_date)->toDateString() ?? now()->toDateString(),
            'description' => 'Loan proceeds from '.$loan->lender_name,
        ], [
            ['1010', $amount, 0],
            ['2010', 0, $amount],
        ]);
    }

    public function postLoanPayment(LoanPayment $payment): ?JournalEntry
    {
        if (JournalEntry::query()->where('loan_payment_id', $payment->loan_payment_id)->exists()) {
            return null;
        }

        $principal = round((float) $payment->principal_paid, 2);
        $interest = round((float) $payment->interest_paid, 2);
        $total = round((float) $payment->total_paid, 2);

        $lines = [];
        if ($principal > 0) {
            $lines[] = ['2010', $principal, 0];
        }
        if ($interest > 0) {
            $lines[] = ['6050', $interest, 0];
        }
        $lines[] = ['1010', 0, $total];

        return $this->createEntry([
            'loan_id' => $payment->loan_id,
            'loan_payment_id' => $payment->loan_payment_id,
            'entry_date' => optional($payment->payment_date)->toDateString() ?? now()->toDateString(),
            'description' => 'Loan payment #'.$payment->loan_payment_id,
        ], $lines);
    }

    /**
     * @param  list<array{0:string,1:float|int,2:float|int}>  $lines  [account_code, debit, credit]
     */
    public function createEntry(array $header, array $lines): JournalEntry
    {
        $debitTotal = round(collect($lines)->sum(fn ($line) => (float) $line[1]), 2);
        $creditTotal = round(collect($lines)->sum(fn ($line) => (float) $line[2]), 2);

        if (abs($debitTotal - $creditTotal) > 0.01) {
            throw new RuntimeException("Unbalanced journal entry: debit {$debitTotal} != credit {$creditTotal}");
        }

        return DB::transaction(function () use ($header, $lines) {
            $entry = JournalEntry::create([
                ...$header,
                'entry_number' => $this->nextEntryNumber(),
            ]);

            foreach ($lines as [$code, $debit, $credit]) {
                if ((float) $debit <= 0 && (float) $credit <= 0) {
                    continue;
                }

                JournalEntryLine::create([
                    'entry_id' => $entry->entry_id,
                    'account_id' => $this->accountId($code),
                    'debit' => round((float) $debit, 2),
                    'credit' => round((float) $credit, 2),
                ]);
            }

            return $entry->load('lines.account');
        });
    }

    public function trialBalance(?string $asOf = null): array
    {
        $asOf = $asOf ?: now()->toDateString();

        $totals = JournalEntryLine::query()
            ->selectRaw('journal_entry_lines.account_id, SUM(journal_entry_lines.debit) as debit_total, SUM(journal_entry_lines.credit) as credit_total')
            ->join('journal_entries', 'journal_entries.entry_id', '=', 'journal_entry_lines.entry_id')
            ->whereDate('journal_entries.entry_date', '<=', $asOf)
            ->groupBy('journal_entry_lines.account_id')
            ->get()
            ->keyBy('account_id');

        return Account::query()
            ->orderBy('account_code')
            ->get()
            ->map(function (Account $account) use ($totals) {
                $row = $totals->get($account->account_id);
                $debits = (float) ($row->debit_total ?? 0);
                $credits = (float) ($row->credit_total ?? 0);
                $isCredit = strtolower((string) $account->normal_balance) === 'credit';
                $normal = $isCredit ? $credits - $debits : $debits - $credits;

                return [
                    'account' => $account,
                    'debit' => (! $isCredit && $normal >= 0) || ($isCredit && $normal < 0) ? abs($normal) : 0.0,
                    'credit' => ($isCredit && $normal >= 0) || (! $isCredit && $normal < 0) ? abs($normal) : 0.0,
                    'balance' => $normal,
                ];
            })
            ->filter(fn ($row) => abs($row['balance']) > 0.0001)
            ->values()
            ->all();
    }

    private function nextEntryNumber(): string
    {
        $count = JournalEntry::query()->count() + 1;

        return sprintf('JE-%s-%04d', now()->format('Ymd'), $count);
    }

    private function accountId(string $code): int
    {
        $account = Account::query()->where('account_code', $code)->first();
        if (! $account) {
            throw new RuntimeException("Account code {$code} is missing. Run AccountSeeder.");
        }

        return (int) $account->account_id;
    }

    private function mapExpenseCategory(string $category): string
    {
        $key = strtolower($category);

        return match (true) {
            str_contains($key, 'salary') || str_contains($key, 'wage') => '6010',
            str_contains($key, 'util') => '6020',
            str_contains($key, 'rent') => '6030',
            str_contains($key, 'interest') => '6050',
            default => '6090',
        };
    }
}
