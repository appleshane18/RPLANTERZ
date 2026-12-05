<?php

namespace App\Http\Controllers\Checker;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('branch');
        $search = trim((string) $request->get('q', ''));

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', '%'.$search.'%')
                        ->orWhere('barcode', 'like', '%'.$search.'%')
                        ->orWhere('category', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $stockMap = Inventory::query()
            ->where('branch_id', $user->branch_id)
            ->get()
            ->keyBy('product_id');

        return view('checker.products', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'active' => 'products',
            'products' => $products,
            'stockMap' => $stockMap,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        $user = $request->user()->loadMissing('branch');

        return view('checker.product-form', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'active' => 'products',
            'product' => null,
            'inventory' => null,
            'mode' => 'create',
            'categories' => $this->categories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedProduct($request);
        $product = $this->inventoryService->upsertProduct($request->user(), $data);

        return redirect()
            ->route('checker.products.barcode', $product)
            ->with('success', 'Product saved. Print or show this barcode for cashier scanning.');
    }

    public function edit(Request $request, Product $product): View
    {
        $user = $request->user()->loadMissing('branch');

        $inventory = Inventory::query()
            ->where('product_id', $product->product_id)
            ->where('branch_id', $user->branch_id)
            ->first();

        return view('checker.product-form', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'active' => 'products',
            'product' => $product,
            'inventory' => $inventory,
            'mode' => 'edit',
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validatedProduct($request, $product);
        $data['product_id'] = $product->product_id;
        $product = $this->inventoryService->upsertProduct($request->user(), $data);

        return redirect()
            ->route('checker.products.barcode', $product)
            ->with('success', 'Product updated. Barcode ready for printing and cashier scanning.');
    }

    public function barcode(Request $request, Product $product): View
    {
        $user = $request->user()->loadMissing('branch');
        $stock = (int) Inventory::query()
            ->where('product_id', $product->product_id)
            ->where('branch_id', $user->branch_id)
            ->value('quantity');

        return view('checker.barcode-show', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'active' => 'barcodes',
            'product' => $product,
            'stock' => $stock,
        ]);
    }

    public function checkBarcode(Request $request): JsonResponse
    {
        $data = $request->validate([
            'barcode' => ['required', 'string', 'max:64'],
            'exclude_id' => ['nullable', 'integer'],
        ]);

        $barcode = trim($data['barcode']);
        $excludeId = isset($data['exclude_id']) ? (int) $data['exclude_id'] : null;

        $existing = Product::query()
            ->where('barcode', $barcode)
            ->when($excludeId, fn ($q) => $q->where('product_id', '!=', $excludeId))
            ->first(['product_id', 'name', 'barcode']);

        return response()->json([
            'available' => $existing === null,
            'barcode' => $barcode,
            'product' => $existing ? [
                'product_id' => (int) $existing->product_id,
                'name' => $existing->name,
                'barcode' => $existing->barcode,
            ] : null,
        ]);
    }

    private function validatedProduct(Request $request, ?Product $product = null): array
    {
        $barcodeRule = ['nullable', 'string', 'max:64'];
        if ($product) {
            $barcodeRule[] = 'unique:products,barcode,'.$product->product_id.',product_id';
        } else {
            $barcodeRule[] = 'unique:products,barcode';
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'unit_of_measure' => ['required', 'string', 'max:50'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'pricing_method' => ['required', 'in:markup,direct'],
            'markup_percentage' => ['nullable', 'numeric', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'barcode' => $barcodeRule,
            'initial_quantity' => ['nullable', 'integer', 'min:0'],
            'reorder_level' => ['nullable', 'integer', 'min:0'],
        ], [
            'barcode.unique' => 'This barcode is already registered to another product. Use a different barcode.',
        ]);
    }

    /**
     * @return list<string>
     */
    private function categories(): array
    {
        return Product::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->filter()
            ->values()
            ->all() ?: ['Fertilizer', 'Seeds', 'Crop Protection', 'Equipment'];
    }
}
