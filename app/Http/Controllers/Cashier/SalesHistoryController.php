<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\SalesTransaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('branch');

        $sales = SalesTransaction::query()
            ->with(['items.product', 'receivable'])
            ->where('branch_id', $user->branch_id)
            ->where('cashier_id', $user->user_id)
            ->orderByDesc('transaction_date')
            ->orderByDesc('transaction_id')
            ->paginate(20);

        return view('cashier.sales-history', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'sales' => $sales,
            'active' => 'sales-history',
        ]);
    }
}
