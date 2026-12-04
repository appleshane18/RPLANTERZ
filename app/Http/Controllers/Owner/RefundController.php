<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Refund;
use App\Services\AccountingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RefundController extends Controller
{
    public function index(Request $request): View
    {
        $refunds = Refund::query()
            ->with(['transaction.branch', 'processedBy', 'approvedBy', 'details.product'])
            ->when($request->query('status') === 'pending', fn ($q) => $q->where('is_approved', false)->whereNull('approved_by'))
            ->when($request->query('status') === 'approved', fn ($q) => $q->where('is_approved', true))
            ->when($request->query('status') === 'rejected', fn ($q) => $q->where('is_approved', false)->whereNotNull('approved_by'))
            ->orderByDesc('refund_date')
            ->paginate(25)
            ->withQueryString();

        return view('owner.refunds', [
            'active' => 'refunds',
            'refunds' => $refunds,
            'status' => $request->query('status'),
        ]);
    }

    public function approve(Request $request, Refund $refund, AccountingService $accounting): RedirectResponse
    {
        if ($refund->is_approved) {
            return back()->with('success', 'Refund is already approved.');
        }

        $refund->update([
            'is_approved' => true,
            'approved_by' => $request->user()->user_id,
        ]);

        $accounting->postRefund($refund->fresh(['details']));

        return back()->with(
            'success',
            'Refund approved and posted to the general journal. Physical restock was already applied when the cashier recorded the return.'
        );
    }

    public function reject(Request $request, Refund $refund): RedirectResponse
    {
        if ($refund->is_approved) {
            return back()->withErrors(['refund' => 'Cannot reject an approved refund.']);
        }

        if ($refund->approved_by && ! $refund->is_approved) {
            return back()->with('success', 'Refund was already marked as rejected.');
        }

        $refund->update([
            'is_approved' => false,
            'approved_by' => $request->user()->user_id,
        ]);

        return back()->with(
            'success',
            'Refund rejected. No journal entry was posted. Any restock from the cashier request remains on inventory.'
        );
    }
}