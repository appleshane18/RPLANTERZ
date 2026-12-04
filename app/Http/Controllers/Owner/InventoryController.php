<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $levels = Inventory::query()
            ->with(['product', 'branch'])
            ->when($request->filled('branch_id'), fn ($q) => $q->where('branch_id', $request->integer('branch_id')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->query('search').'%';
                $q->whereHas('product', fn ($p) => $p->where('name', 'like', $term)->orWhere('category', 'like', $term));
            })
            ->when($request->query('stock') === 'low', fn ($q) => $q->where('quantity', '>', 0)->whereColumn('quantity', '<=', 'reorder_level'))
            ->when($request->query('stock') === 'out', fn ($q) => $q->where('quantity', '<=', 0))
            ->orderBy('branch_id')
            ->orderBy('product_id')
            ->paginate(40)
            ->withQueryString();

        $branches = Branch::orderBy('branch_name')->get();

        return view('owner.inventory', [
            'active' => 'inventory',
            'levels' => $levels,
            'branches' => $branches,
            'filters' => $request->only(['branch_id', 'search', 'stock']),
        ]);
    }
}