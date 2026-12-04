<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\SalesTransaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $sales = SalesTransaction::query()
            ->with(['branch', 'cashier', 'items.product', 'receivable'])
            ->when($request->filled('branch_id'), fn ($q) => $q->where('branch_id', $request->integer('branch_id')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('transaction_date', '>=', $request->query('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('transaction_date', '<=', $request->query('to')))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('receipt_number', 'like', "%{$search}%")
                        ->orWhereHas('cashier', fn ($c) => $c->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('transaction_date')
            ->orderByDesc('transaction_id')
            ->paginate(25)
            ->withQueryString();

        $branches = Branch::orderBy('branch_name')->get();

        return view('owner.sales-history', [
            'active' => 'sales-history',
            'sales' => $sales,
            'branches' => $branches,
            'filters' => $request->only(['branch_id', 'from', 'to', 'search']),
        ]);
    }
}