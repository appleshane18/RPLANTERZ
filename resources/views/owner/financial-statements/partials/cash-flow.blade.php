<div class="table-scroll-hint overflow-x-auto">
    <table class="w-full min-w-[560px] text-left text-sm">
        <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-4 py-3">Particulars</th>
                <th class="px-4 py-3 text-right">Amount (₱)</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <tr class="bg-slate-50/70">
                <td class="px-4 py-3 font-extrabold text-slate-800" colspan="2">Cash flows from operating activities (indirect method)</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Net income</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($cashFlow['net_income'], 2) }}</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Add: Depreciation</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($cashFlow['depreciation'], 2) }}</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">{{ $cashFlow['delta_ar'] >= 0 ? 'Less' : 'Add' }}: {{ $cashFlow['delta_ar'] >= 0 ? 'Increase' : 'Decrease' }} in accounts receivable</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format(-1 * $cashFlow['delta_ar'], 2) }}</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">{{ $cashFlow['delta_inventory'] >= 0 ? 'Less' : 'Add' }}: {{ $cashFlow['delta_inventory'] >= 0 ? 'Increase' : 'Decrease' }} in inventory</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format(-1 * $cashFlow['delta_inventory'], 2) }}</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">{{ ($cashFlow['delta_ap'] ?? 0) >= 0 ? 'Add' : 'Less' }}: {{ ($cashFlow['delta_ap'] ?? 0) >= 0 ? 'Increase' : 'Decrease' }} in accounts payable</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($cashFlow['delta_ap'] ?? 0, 2) }}</td>
            </tr>
            <tr class="font-bold">
                <td class="px-4 py-3 text-slate-900">Net cash from operating activities</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($cashFlow['operating'], 2) }}</td>
            </tr>

            <tr class="bg-slate-50/70">
                <td class="px-4 py-3 font-extrabold text-slate-800" colspan="2">Cash flows from investing activities</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Acquisition of property and equipment</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($cashFlow['investing'], 2) }}</td>
            </tr>
            <tr class="font-bold">
                <td class="px-4 py-3 text-slate-900">Net cash from investing activities</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($cashFlow['investing'], 2) }}</td>
            </tr>

            <tr class="bg-slate-50/70">
                <td class="px-4 py-3 font-extrabold text-slate-800" colspan="2">Cash flows from financing activities</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Net loan proceeds / (repayments), capital, and drawings</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($cashFlow['financing'], 2) }}</td>
            </tr>
            <tr class="font-bold">
                <td class="px-4 py-3 text-slate-900">Net cash from financing activities</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($cashFlow['financing'], 2) }}</td>
            </tr>

            <tr class="font-bold bg-slate-50/80">
                <td class="px-4 py-3 text-slate-900">Net increase (decrease) in cash</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($cashFlow['net_change'], 2) }}</td>
            </tr>
            <tr>
                <td class="px-4 py-3 text-slate-700">Cash at beginning of period</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($cashFlow['beginning_cash'], 2) }}</td>
            </tr>
            <tr class="border-t-2 border-teal-200 bg-teal-50/50 font-extrabold text-teal-900">
                <td class="px-4 py-4">Cash at end of period</td>
                <td class="px-4 py-4 text-right text-lg tabular-nums">{{ number_format($cashFlow['ending_cash'], 2) }}</td>
            </tr>
        </tbody>
    </table>
</div>
@if (! $cashFlow['reconciled'])
    <p class="mt-3 text-xs font-semibold text-amber-700">
        Note: Computed net change + beginning cash may not exactly equal ending cash when non-cash or unposted items exist. Ending cash follows the Cash ledger balance.
    </p>
@endif
