<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Notification;
use App\Models\Product;
use App\Services\SaleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PosController extends Controller
{
    public function __construct(private readonly SaleService $saleService)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $user->loadMissing('branch');

        $unreadNotifications = (int) cache()->remember(
            'unread_notifications_'.$user->user_id,
            20,
            fn () => Notification::query()
                ->where('user_id', $user->user_id)
                ->where('is_read', false)
                ->count()
        );

        return view('cashier.pos', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'products' => $this->productsForBranch((int) $user->branch_id),
            'unreadNotifications' => $unreadNotifications,
            'active' => 'pos',
        ]);
    }

    public function products(Request $request): JsonResponse
    {
        $user = $request->user();
        $products = $this->productsForBranch((int) $user->branch_id);

        return response()->json([
            'products' => $products,
            'count' => count($products),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'max:120'],
            'exact' => ['nullable', 'boolean'],
        ]);

        $query = trim($data['q']);
        $exact = $request->boolean('exact');
        $branchId = (int) $request->user()->branch_id;

        $productsQuery = Product::query();

        if ($exact) {
            // Camera / barcode scanner: registered barcode only
            $productsQuery->where('barcode', $query);
        } else {
            $productsQuery
                ->where(function ($builder) use ($query) {
                    $builder->where('barcode', $query)
                        ->orWhere('name', 'like', '%'.$query.'%')
                        ->orWhere('barcode', 'like', '%'.$query.'%');
                })
                ->orderByRaw('CASE WHEN barcode = ? THEN 0 ELSE 1 END', [$query]);
        }

        $found = $productsQuery
            ->orderBy('name')
            ->limit($exact ? 1 : 20)
            ->get([
                'product_id',
                'barcode',
                'name',
                'category',
                'description',
                'unit_of_measure',
                'selling_price',
            ]);

        $stockByProduct = Inventory::query()
            ->where('branch_id', $branchId)
            ->whereIn('product_id', $found->pluck('product_id'))
            ->get(['product_id', 'quantity', 'reorder_level'])
            ->keyBy('product_id');

        $products = $found
            ->map(fn (Product $product) => $this->mapProduct(
                $product,
                $branchId,
                $stockByProduct->get($product->product_id)
            ))
            ->values();

        return response()->json([
            'products' => $products,
            'exact' => $exact,
            'matched' => $products->isNotEmpty(),
        ]);
    }

    public function storeSale(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,product_id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', 'string', 'in:cash,credit,account'],
            'cash_tendered' => ['nullable', 'numeric', 'min:0'],
            'customer_name' => ['nullable', 'string', 'max:150'],
            'customer_contact' => ['nullable', 'string', 'max:50'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'client_uuid' => ['nullable', 'string', 'max:80'],
            'sync_status' => ['nullable', 'string', 'in:synced,pending_sync'],
        ]);

        $sale = $this->saleService->createSale($request->user(), $payload);

        return response()->json([
            'message' => 'Sale completed successfully.',
            'sale' => [
                'transaction_id' => $sale->transaction_id,
                'receipt_number' => $sale->receipt_number,
                'total_amount' => (float) $sale->total_amount,
                'change_amount' => (float) $sale->change_amount,
                'payment_method' => $sale->payment_method,
                'sync_status' => $sale->sync_status,
                'transaction_date' => optional($sale->transaction_date)?->toIso8601String(),
                'customer_name' => $sale->receivable?->customer_name,
            ],
            'products' => $this->productsForBranch((int) $request->user()->branch_id),
        ], 201);
    }

    public function syncSales(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'sales' => ['required', 'array', 'min:1'],
            'sales.*.client_uuid' => ['required', 'string', 'max:80'],
            'sales.*.items' => ['required', 'array', 'min:1'],
            'sales.*.items.*.product_id' => ['required', 'integer', 'exists:products,product_id'],
            'sales.*.items.*.quantity' => ['required', 'integer', 'min:1'],
            'sales.*.payment_method' => ['required', 'string', 'in:cash,credit,account'],
            'sales.*.cash_tendered' => ['nullable', 'numeric', 'min:0'],
            'sales.*.customer_name' => ['nullable', 'string', 'max:150'],
            'sales.*.customer_contact' => ['nullable', 'string', 'max:50'],
            'sales.*.discount_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $synced = [];
        $failed = [];

        foreach ($payload['sales'] as $salePayload) {
            try {
                $salePayload['sync_status'] = 'synced';
                $sale = $this->saleService->createSale($request->user(), $salePayload);

                $synced[] = [
                    'client_uuid' => $salePayload['client_uuid'],
                    'receipt_number' => $sale->receipt_number,
                    'transaction_id' => $sale->transaction_id,
                ];
            } catch (\Throwable $exception) {
                $failed[] = [
                    'client_uuid' => $salePayload['client_uuid'],
                    'error' => $exception->getMessage(),
                ];
            }
        }

        return response()->json([
            'synced' => $synced,
            'failed' => $failed,
            'products' => $this->productsForBranch((int) $request->user()->branch_id),
        ]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function productsForBranch(int $branchId): array
    {
        if ($branchId <= 0) {
            return [];
        }

        $stockByProduct = Inventory::query()
            ->where('branch_id', $branchId)
            ->get(['product_id', 'quantity', 'reorder_level'])
            ->keyBy('product_id');

        return Product::query()
            ->orderBy('name')
            ->get([
                'product_id',
                'barcode',
                'name',
                'category',
                'description',
                'unit_of_measure',
                'selling_price',
            ])
            ->map(function (Product $product) use ($stockByProduct) {
                $inventory = $stockByProduct->get($product->product_id);
                $stock = (int) ($inventory?->quantity ?? 0);
                $reorderLevel = (int) ($inventory?->reorder_level ?? 0);

                return [
                    'id' => (int) $product->product_id,
                    'product_id' => (int) $product->product_id,
                    'barcode' => $product->barcode,
                    'name' => $product->name,
                    'category' => $product->category,
                    'description' => $product->description ?: ($product->unit_of_measure ?: ''),
                    'unit' => $product->unit_of_measure,
                    'price' => (float) $product->selling_price,
                    'stock' => $stock,
                    'reorder_level' => $reorderLevel,
                    'lowStock' => $stock > 0 && $reorderLevel > 0 && $stock <= $reorderLevel,
                    'outOfStock' => $stock <= 0,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function mapProduct(Product $product, int $branchId, ?Inventory $inventory = null): array
    {
        $inventory ??= Inventory::query()
            ->where('product_id', $product->product_id)
            ->where('branch_id', $branchId)
            ->first();

        $stock = (int) ($inventory?->quantity ?? 0);
        $reorderLevel = (int) ($inventory?->reorder_level ?? 0);

        return [
            'id' => (int) $product->product_id,
            'product_id' => (int) $product->product_id,
            'barcode' => $product->barcode,
            'name' => $product->name,
            'category' => $product->category,
            'description' => $product->description ?: ($product->unit_of_measure ?: ''),
            'unit' => $product->unit_of_measure,
            'price' => (float) $product->selling_price,
            'stock' => $stock,
            'reorder_level' => $reorderLevel,
            'lowStock' => $stock > 0 && $reorderLevel > 0 && $stock <= $reorderLevel,
            'outOfStock' => $stock <= 0,
        ];
    }
}
