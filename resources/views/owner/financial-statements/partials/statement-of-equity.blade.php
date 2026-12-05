<div class="table-scroll-hint overflow-x-auto">
    <table class="w-full min-w-[560px] text-left text-sm">
        <thead class="bg-slate-50 text-[10px] font-extrabold uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-4 py-3">Particulars</th>
                <th class="px-4 py-3 text-right">Amount (₱)</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <tr>
                <td class="px-4 py-3 text-slate-700">Equity, beginning of period</td>
                <td class="px-4 py-3 text-right font-semibold tabular-nums">{{ number_format($equity['beginning'], 2) }}</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Add: Capital contributions</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($equity['contributions'], 2) }}</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Add: Net income for the period</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($equity['net_income'], 2) }}</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Less: Owner’s withdrawals / drawings</td>
                <td class="px-4 py-3 text-right tabular-nums">({{ number_format($equity['withdrawals'], 2) }})</td>
            </tr>
            <tr class="border-t-2 border-sky-200 bg-sky-50/50 font-extrabold text-sky-900">
                <td class="px-4 py-4">Equity, end of period</td>
                <td class="px-4 py-4 text-right text-lg tabular-nums">{{ number_format($equity['ending'], 2) }}</td>
            </tr>
        </tbody>
    </table>
</div>
