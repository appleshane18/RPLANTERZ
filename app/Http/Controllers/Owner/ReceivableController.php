<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\AccountsReceivable;
use App\Models\ReceivablePayment;
use App\Services\AccountingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReceivableController extends Controller
{
    public function index(Request $request): View
    {
        $receivables = AccountsReceivable::query()
            ->with(['transaction.branch', 'payments'])
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->query('search').'%';
                $q->where('customer_name', 'like', $term);
            })
            ->orderByDesc('due_date')
            ->paginate(25)
            ->withQueryString();

        return view('owner.receivables', [
            'active' => 'receivables',
            'receivables' => $receivables,
            'filters' => $request->only(['status', 'search']),
        ]);
    }

    public function storePayment(Request $request, AccountsReceivable $receivable, AccountingService $accounting): RedirectResponse
    {
        $data = $request->validate([
            'amount_paid' => ['required', 'numeric', 'min:0.01'],
            'payment_date' => ['required', 'date'],
            'reference_no' => ['nullable', 'string', 'max:100'],
        ]);

        $amount = round((float) $data['amount_paid'], 2);
        $balance = round((float) $receivable->balance_remaining, 2);

        if ($amount > $balance) {
            return back()->withErrors(['amount_paid' => 'Payment exceeds balance remaining.']);
        }

        DB::transaction(function () use ($request, $receivable, $data, $amount, $accounting) {
            $payment = ReceivablePayment::create([
                'receivable_id' => $receivable->receivable_id,
                'acknowledged_by' => $request->user()->user_id,
                'amount_paid' => $amount,
                'payment_date' => $data['payment_date'],
                'reference_no' => $data['reference_no'] ?? null,
            ]);

            $newBalance = round((float) $receivable->balance_remaining - $amount, 2);
            if ($newBalance <= 0) {
                $newBalance = 0;
                $status = 'paid';
            } elseif ($newBalance < (float) $receivable->total_amount_due) {
                $status = 'partial';
            } else {
                $status = 'open';
            }

            $receivable->update([
                'balance_remaining' => $newBalance,
                'status' => $status,
            ]);

            $accounting->postReceivablePayment($payment);
        });

        return back()->with('success', 'Payment recorded and posted to the general journal.');
    }
}