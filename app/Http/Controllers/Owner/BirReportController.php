<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Services\BirReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BirReportController extends Controller
{
    public function index(Request $request, BirReportService $bir): View
    {
        $report = $request->query('report', 'overview');
        $allowed = ['overview', 'percentage-tax', 'income-tax', 'sales-book', 'inventory-list'];
        if (! in_array($report, $allowed, true)) {
            $report = 'overview';
        }

        $from = $request->query('from', now()->startOfQuarter()->toDateString());
        $to = $request->query('to', now()->toDateString());
        $branchId = $request->filled('branch_id') ? (int) $request->query('branch_id') : null;

        $data = $bir->build($from, $to, $branchId);

        return view('owner.bir', [
            'active' => 'bir',
            'report' => $report,
            'branches' => Branch::orderBy('branch_name')->get(),
            ...$data,
            'categories' => [
                [
                    'key' => 'percentage-tax',
                    'title' => 'Percentage Tax',
                    'form' => 'BIR Form 2551Q',
                    'blurb' => '2551Q-style quarterly percentage tax on net receipts after approved returns.',
                    'icon' => 'percent',
                    'tone' => 'amber',
                    'amount' => $data['percentageTax'],
                    'amount_label' => 'Tax due (reference)',
                ],
                [
                    'key' => 'income-tax',
                    'title' => 'Income Tax Reference',
                    'form' => '1701 / 1701Q worksheet',
                    'blurb' => 'Net sales, FIFO COGS, itemized expenses, and taxable income for filing prep.',
                    'icon' => 'calculator',
                    'tone' => 'sky',
                    'amount' => $data['taxableIncome'],
                    'amount_label' => 'Taxable income (reference)',
                ],
                [
                    'key' => 'sales-book',
                    'title' => 'Sales Book',
                    'form' => 'Books of Accounts · Sales Journal',
                    'blurb' => 'Chronological OR/receipt register with discounts and cashier columns.',
                    'icon' => 'book-open',
                    'tone' => 'teal',
                    'amount' => $data['netReceipts'],
                    'amount_label' => 'Net receipts',
                ],
                [
                    'key' => 'inventory-list',
                    'title' => 'Annual Inventory List',
                    'form' => 'RMC No. 57-2015 reference',
                    'blurb' => 'Stock on hand valued at FIFO batch cost when available.',
                    'icon' => 'boxes',
                    'tone' => 'green',
                    'amount' => $data['inventoryTotal'],
                    'amount_label' => 'Inventory at cost',
                ],
            ],
        ]);
    }
}
