<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PendingSyncController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('branch');

        return view('cashier.pending-sync', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'syncUrl' => route('cashier.sales.sync'),
            'productsUrl' => route('cashier.products'),
            'active' => 'pending-sync',
        ]);
    }
}
