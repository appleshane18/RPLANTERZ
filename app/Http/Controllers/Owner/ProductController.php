<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Branch;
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
        $search = trim((string) $request->query('search', ''));

        $products = Product::query()
            ->withSum('inventory as total_stock', 'quantity')
            ->when($search !== '', fn ($q) => $q->where(function ($inner) use ($search) {
                $inner->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(30)
            ->withQueryString();

        return view('owner.products', [
            'active' => 'products',
            'products' => $products,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        return view('owner.product-form', [
            'active' => 'products',
            'product' => null,
            'inventory' => null,
            'mode' => 'create',
            'branches' => Branch::query()->orderBy('branch_name')->get(['branch_id', 'branch_name']),
            'selectedBranchId' => old('branch_id'),
            'categories' => $this->categories(),
            'currentUser' => $request->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedProduct($request);
        $product = $this->inventoryService->upsertProduct($request->user(), $data);

        return redirect()
            ->route('owner.products.edit', $product)
            ->with('success', 'Product created. Barcode: '.$product->barcode);
    }

    public function edit(Request $request, Product $product): View
    {
        $branches = Branch::query()->orderBy('branch_name')->get(['branch_id', 'branch_name']);
        $branchId = (int) old('branch_id', $request->query('branch_id', $branches->first()?->branch_id ?? 0));

        $inventory = $branchId > 0
            ? Inventory::query()
                ->where('product_id', $product->product_id)
                ->where('branch_id', $branchId)
                ->first()
            : null;

        return view('owner.product-form', [
            'active' => 'products',
            'product' => $product,
            'inventory' => $inventory,
            'mode' => 'edit',
            'branches' => $branches,
            'selectedBranchId' => $branchId > 0 ? $branchId : null,
            'categories' => $this->categories(),
            'currentUser' => $request->user(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validatedProduct($request, $product);
        $data['product_id'] = $product->product_id;
        $product = $this->inventoryService->upsertProduct($request->user(), $data);

        return redirect()
            ->route('owner.products.edit', [
                'product' => $product,
                'branch_id' => $data['branch_id'] ?? null,
            ])
            ->with('success', 'Product updated.');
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
            'branch_id' => ['required', 'integer', 'exists:branches,branch_id'],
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
