<?php

namespace App\Http\Controllers\Checker;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BarcodeController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('branch');
        $search = trim((string) $request->get('q', ''));

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', '%'.$search.'%')
                        ->orWhere('barcode', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('name')
            ->paginate(24)
            ->withQueryString();

        $stockMap = Inventory::query()
            ->where('branch_id', $user->branch_id)
            ->pluck('quantity', 'product_id');

        return view('checker.barcodes', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'active' => 'barcodes',
            'products' => $products,
            'stockMap' => $stockMap,
            'search' => $search,
        ]);
    }
}
