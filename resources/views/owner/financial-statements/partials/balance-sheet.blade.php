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
                <td class="px-4 py-3 font-extrabold text-slate-800" colspan="2">Current assets</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Cash</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($balance['cash'], 2) }}</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Accounts receivable</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($balance['ar'], 2) }}</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Inventory</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($balance['inventory'], 2) }}</td>
            </tr>

            <tr class="bg-slate-50/70">
                <td class="px-4 py-3 font-extrabold text-slate-800" colspan="2">Non-current assets</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Property and equipment (at cost)</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($balance['ppe_gross'], 2) }}</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Less: Accumulated depreciation</td>
                <td class="px-4 py-3 text-right tabular-nums">({{ number_format($balance['accum_dep'], 2) }})</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 font-semibold text-slate-800">Property and equipment — net</td>
                <td class="px-4 py-3 text-right font-semibold tabular-nums">{{ number_format($balance['ppe_net'], 2) }}</td>
            </tr>
            <tr class="font-extrabold bg-teal-50/50 text-teal-900">
                <td class="px-4 py-3">Total assets</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($balance['total_assets'], 2) }}</td>
            </tr>

            <tr class="bg-slate-50/70">
                <td class="px-4 py-3 font-extrabold text-slate-800" colspan="2">Liabilities</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Accounts payable</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($balance['accounts_payable'] ?? 0, 2) }}</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Loans payable</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($balance['loans_payable'], 2) }}</td>
            </tr>
            <tr class="font-bold">
                <td class="px-4 py-3 text-slate-900">Total liabilities</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($balance['total_liabilities'], 2) }}</td>
            </tr>

            <tr class="bg-slate-50/70">
                <td class="px-4 py-3 font-extrabold text-slate-800" colspan="2">Equity</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Owner’s capital</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($balance['capital'], 2) }}</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Less: Owner’s withdrawals</td>
                <td class="px-4 py-3 text-right tabular-nums">({{ number_format($balance['withdrawals'], 2) }})</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Prior period earnings (unclosed)</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($balance['prior_earnings'], 2) }}</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Current period net income</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($balance['current_earnings'], 2) }}</td>
            </tr>
            <tr class="font-bold">
                <td class="px-4 py-3 text-slate-900">Total equity</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($balance['total_equity'], 2) }}</td>
            </tr>
            <tr class="border-t-2 border-violet-200 bg-violet-50/40 font-extrabold text-violet-900">
                <td class="px-4 py-4">Total liabilities and equity</td>
                <td class="px-4 py-4 text-right text-lg tabular-nums">{{ number_format($balance['liabilities_and_equity'], 2) }}</td>
            </tr>
        </tbody>
    </table>
</div>
