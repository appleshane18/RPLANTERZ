<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\StockTransfer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransferController extends Controller
{
    public function index(Request $request): View
    {
        $transfers = StockTransfer::query()
            ->with(['product', 'sourceBranch', 'destinationBranch', 'requestedBy', 'receivedBy'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->orderByDesc('transfer_date')
            ->paginate(30)
            ->withQueryString();

        return view('owner.transfers', [
            'active' => 'transfers',
            'transfers' => $transfers,
            'status' => $request->query('status'),
        ]);
    }
}