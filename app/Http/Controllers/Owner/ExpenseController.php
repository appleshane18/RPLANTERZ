<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $expenses = Expense::query()
            ->with(['branch', 'encodedBy'])
            ->where('is_voided', false)
            ->when($request->filled('branch_id'), fn ($q) => $q->where('branch_id', $request->integer('branch_id')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('expense_date', '>=', $request->query('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('expense_date', '<=', $request->query('to')))
            ->orderByDesc('expense_date')
            ->orderByDesc('expense_id')
            ->paginate(30)
            ->withQueryString();

        $branches = Branch::orderBy('branch_name')->get();
        $totalShown = (float) $expenses->sum('amount');

        return view('owner.expenses', [
            'active' => 'expenses',
            'expenses' => $expenses,
            'branches' => $branches,
            'totalShown' => $totalShown,
            'filters' => $request->only(['branch_id', 'from', 'to']),
        ]);
    }
}