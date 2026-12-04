<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Services\AccountingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('branch');

        $expenses = Expense::query()
            ->where('branch_id', $user->branch_id)
            ->where('encoded_by', $user->user_id)
            ->where('is_voided', false)
            ->orderByDesc('expense_date')
            ->orderByDesc('expense_id')
            ->paginate(20);

        return view('cashier.expenses', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'expenses' => $expenses,
            'active' => 'expenses',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'expense_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $expense = Expense::create([
            'branch_id' => $user->branch_id,
            'encoded_by' => $user->user_id,
            'category' => $data['category'],
            'amount' => $data['amount'],
            'expense_date' => $data['expense_date'],
            'description' => $data['description'] ?? null,
            'is_voided' => false,
        ]);

        app(AccountingService::class)->postExpense($expense);

        return redirect()
            ->route('cashier.expenses.index')
            ->with('success', 'Expense recorded successfully.');
    }
}
