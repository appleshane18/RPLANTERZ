<?php

namespace App\Http\Controllers;

use App\Models\AccountsReceivable;
use App\Models\Expense;
use App\Models\ProductBatch;
use App\Models\ReceivablePayment;
use App\Models\Refund;
use App\Models\SalesTransaction;
use App\Models\StockTransfer;
use App\Services\BirReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function birPercentageTax(Request $request, BirReportService $bir): View
    {
        $this->authorizeOwnerOnly();

        return view('documents.bir.percentage-tax', $this->birPayload($request, $bir) + [
            'title' => 'BIR Form 2551Q Reference',
        ]);
    }

    public function birIncomeTax(Request $request, BirReportService $bir): View
    {
        $this->authorizeOwnerOnly();

        return view('documents.bir.income-tax', $this->birPayload($request, $bir) + [
            'title' => 'Income Tax Reference',
        ]);
    }

    public function birSalesBook(Request $request, BirReportService $bir): View
    {
        $this->authorizeOwnerOnly();

        return view('documents.bir.sales-book', $this->birPayload($request, $bir) + [
            'title' => 'Sales Book',
        ]);
    }

    public function birInventoryList(Request $request, BirReportService $bir): View
    {
        $this->authorizeOwnerOnly();

        return view('documents.bir.inventory-list', $this->birPayload($request, $bir) + [
            'title' => 'Annual Inventory List',
        ]);
    }

    public function saleReceipt(SalesTransaction $sale): View
    {
        $this->authorizeBranchAccess($sale->branch_id);

        $sale->load(['items.product', 'cashier', 'branch', 'receivable']);

        return view('documents.sale-receipt', [
            'sale' => $sale,
            'title' => 'Sales Receipt',
        ]);
    }

    public function refundReceipt(Refund $refund): View
    {
        $refund->load(['transaction.branch', 'details.product', 'processedBy', 'approvedBy']);
        $this->authorizeBranchAccess($refund->transaction?->branch_id);

        return view('documents.refund-receipt', [
            'refund' => $refund,
            'title' => 'Refund Receipt',
        ]);
    }

    public function expenseVoucher(Expense $expense): View
    {
        $this->authorizeBranchAccess($expense->branch_id);
        $expense->load(['branch', 'encodedBy']);

        return view('documents.expense-voucher', [
            'expense' => $expense,
            'title' => 'Expense Voucher',
        ]);
    }

    public function transferReceipt(StockTransfer $transfer): View
    {
        $user = request()->user();
        if (
            ! $user->isOwner()
            && (int) $user->branch_id !== (int) $transfer->source_branch_id
            && (int) $user->branch_id !== (int) $transfer->destination_branch_id
        ) {
            abort(403);
        }

        $transfer->load(['product', 'sourceBranch', 'destinationBranch', 'requestedBy', 'receivedBy']);

        return view('documents.transfer-receipt', [
            'transfer' => $transfer,
            'title' => 'Trust Receipt Agreement',
        ]);
    }

    public function purchaseReceipt(ProductBatch $batch): View
    {
        $this->authorizeBranchAccess($batch->branch_id);
        $batch->load(['product', 'branch']);

        return view('documents.purchase-receipt', [
            'batch' => $batch,
            'title' => 'Supplier Purchase Receipt',
        ]);
    }

    public function receivableReceipt(AccountsReceivable $receivable, ReceivablePayment $payment): View
    {
        $receivable->load(['transaction.branch']);
        $this->authorizeBranchAccess($receivable->transaction?->branch_id);
        $payment->load('acknowledgedBy');

        return view('documents.receivable-receipt', [
            'receivable' => $receivable,
            'payment' => $payment,
            'title' => 'Collection Receipt',
        ]);
    }

    private function birPayload(Request $request, BirReportService $bir): array
    {
        $from = $request->query('from', now()->startOfQuarter()->toDateString());
        $to = $request->query('to', now()->toDateString());
        $branchId = $request->filled('branch_id') ? (int) $request->query('branch_id') : null;

        return $bir->build($from, $to, $branchId);
    }

    private function authorizeOwnerOnly(): void
    {
        if (! request()->user()?->isOwner()) {
            abort(403);
        }
    }

    private function authorizeBranchAccess(?int $branchId): void
    {
        $user = request()->user();
        if ($user->isOwner()) {
            return;
        }

        if (! $branchId || (int) $user->branch_id !== (int) $branchId) {
            abort(403);
        }
    }
}
