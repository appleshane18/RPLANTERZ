<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Product;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        $branchMap = Branch::query()->get()->keyBy('branch_id');

        $kabacanIds = $branchMap->filter(fn (Branch $b) => stripos($b->branch_name, 'Kabacan') !== false)->pluck('branch_id');
        $mlangIds = $branchMap->filter(fn (Branch $b) => stripos($b->branch_name, 'M\'lang') !== false || stripos($b->branch_name, 'Mlang') !== false)->pluck('branch_id');

        $products = Product::query()
            ->with(['inventory'])
            ->orderBy('name')
            ->get()
            ->map(function (Product $product) use ($kabacanIds, $mlangIds) {
                $stock = (int) $product->inventory->sum('quantity');
                $kabacan = (int) $product->inventory->whereIn('branch_id', $kabacanIds)->sum('quantity');
                $mlang = (int) $product->inventory->whereIn('branch_id', $mlangIds)->sum('quantity');

                return [
                    'name' => $product->name,
                    'category' => $product->category ?: 'General',
                    'brand' => $product->category ?: 'RPLANTERZ',
                    'price' => (float) $product->selling_price,
                    'stock' => $stock,
                    'unit' => $product->unit_of_measure ?: 'unit',
                    'kabacan' => $kabacan,
                    'mlang' => $mlang,
                ];
            })
            ->values()
            ->all();

        return view('customer.catalog', compact('products'));
    }
}