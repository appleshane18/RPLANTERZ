<?php

namespace App\Http\Controllers\Checker;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryLevelController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('branch');
        $filter = $request->get('status', 'all');

        $rows = Inventory::query()
            ->with('product')
            ->where('branch_id', $user->branch_id)
            ->when($filter === 'low', function ($query) {
                $query->whereColumn('quantity', '<=', 'reorder_level')->where('quantity', '>', 0);
            })
            ->when($filter === 'out', function ($query) {
                $query->where('quantity', '<=', 0);
            })
            ->when($filter === 'healthy', function ($query) {
                $query->whereColumn('quantity', '>', 'reorder_level');
            })
            ->orderBy('quantity')
            ->paginate(25)
            ->withQueryString();

        return view('checker.inventory-levels', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'active' => 'inventory-levels',
            'rows' => $rows,
            'filter' => $filter,
        ]);
    }
}
