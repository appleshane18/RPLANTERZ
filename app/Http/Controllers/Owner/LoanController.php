<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\LoanPayment;
use App\Services\AccountingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::query()
            ->with(['payments'])
            ->orderByDesc('acquisition_date')
            ->get();

        return view('owner.loans', [
            'active' => 'loans',
            'loans' => $loans,
        ]);
    }

    public function store(Request $request, AccountingService $accounting): RedirectResponse
    {
        $data = $request->validate([
            'lender_name' => ['required', 'string', 'max:150'],
            'principal_amount' => ['required', 'numeric', 'min:0.01'],
            'interest_rate' => ['nullable', 'numeric', 'min:0'],
            'term_months' => ['required', 'integer', 'min:1'],
            'monthly_amortization' => ['nullable', 'numeric', 'min:0'],
            'acquisition_date' => ['required', 'date'],
        ]);

        $principal = round((float) $data['principal_amount'], 2);
        $rate = round((float) ($data['interest_rate'] ?? 0), 2);
        $term = (int) $data['term_months'];

        $monthly = isset($data['monthly_amortization'])
            ? round((float) $data['monthly_amortization'], 2)
            : round(($principal / $term) + ($principal * $rate / 100 / 12), 2);

        $loan = Loan::create([
            'lender_name' => $data['lender_name'],
            'principal_amount' => $principal,
            'interest_rate' => $rate,
            'term_months' => $term,
            'monthly_amortization' => $monthly,
            'balance_remaining' => $principal,
            'acquisition_date' => $data['acquisition_date'],
            'status' => 'active',
        ]);

        $accounting->postLoanAcquisition($loan);

        return back()->with('success', 'Loan recorded and proceeds posted to the general journal.');
    }

    public function storePayment(Request $request, Loan $loan, AccountingService $accounting): RedirectResponse
    {
        $data = $request->validate([
            'total_paid' => ['required', 'numeric', 'min:0.01'],
            'payment_date' => ['required', 'date'],
        ]);

        $paymentAmount = round((float) $data['total_paid'], 2);
        $balance = round((float) $loan->balance_remaining, 2);

        if ($paymentAmount > $balance + ($balance * (float) $loan->interest_rate / 100 / 12) + 0.01) {
            return back()->withErrors(['total_paid' => 'Payment amount looks too high for the current balance.']);
        }

        DB::transaction(function () use ($loan, $data, $paymentAmount, $accounting) {
            $balance = (float) $loan->balance_remaining;
            $interest = min($balance * (float) $loan->interest_rate / 100 / 12, $paymentAmount);
            $interest = round($interest, 2);
            $principal = round($paymentAmount - $interest, 2);

            if ($principal > $balance) {
                $principal = $balance;
                $interest = round($paymentAmount - $principal, 2);
            }

            $payment = LoanPayment::create([
                'loan_id' => $loan->loan_id,
                'principal_paid' => $principal,
                'interest_paid' => $interest,
                'total_paid' => $paymentAmount,
                'payment_date' => $data['payment_date'],
            ]);

            $newBalance = round($balance - $principal, 2);
            $loan->update([
                'balance_remaining' => max($newBalance, 0),
                'status' => $newBalance <= 0 ? 'fulfilled' : 'active',
            ]);

            $accounting->postLoanPayment($payment);
        });

        return back()->with('success', 'Loan payment recorded and posted.');
    }
}