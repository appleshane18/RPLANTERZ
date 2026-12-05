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
                <td class="px-4 py-3 text-slate-700">Gross sales</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($income['gross_sales'], 2) }}</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Less: Sales returns and allowances</td>
                <td class="px-4 py-3 text-right tabular-nums">({{ number_format($income['sales_returns'], 2) }})</td>
            </tr>
            <tr class="font-bold">
                <td class="px-4 py-3 text-slate-900">Net sales</td>
                <td class="px-4 py-3 text-right tabular-nums">{{ number_format($income['net_sales'], 2) }}</td>
            </tr>
            <tr>
                <td class="px-4 py-3 pl-8 text-slate-700">Less: Cost of goods sold</td>
                <td class="px-4 py-3 text-right tabular-nums">({{ number_format($income['cogs'], 2) }})</td>
            </tr>
            @if (abs($income['inventory_loss']) > 0.0001)
                <tr>
                    <td class="px-4 py-3 pl-8 text-slate-700">Less: Inventory losses</td>
                    <td class="px-4 py-3 text-right tabular-nums">({{ number_format($income['inventory_loss'], 2) }})</td>
                </tr>
            @endif
            <tr class="font-bold bg-slate-50/80">
                <td class="px-4 py-3 text-slate-900">Gross profit</td>
                <td class="px-4 py-3 text-right text-teal-700 tabular-nums">{{ number_format($income['gross_profit'], 2) }}</td>
            </tr>

            <tr class="bg-slate-50/70">
                <td class="px-4 py-3 font-extrabold text-slate-800" colspan="2">Operating expenses</td>
            </tr>
            @forelse ($income['opex_lines'] as $line)
                <tr>
                    <td class="px-4 py-3 pl-8 text-slate-700">{{ $line['label'] }} <span class="font-mono text-[10px] text-slate-400">{{ $line['code'] }}</span></td>
                    <td class="px-4 py-3 text-right tabular-nums">({{ number_format($line['amount'], 2) }})</td>
                </tr>
            @empty
                <tr>
                    <td class="px-4 py-3 pl-8 text-slate-500">No operating expenses posted for the period</td>
                    <td class="px-4 py-3 text-right tabular-nums">0.00</td>
                </tr>
            @endforelse
            <tr class="font-bold">
                <td class="px-4 py-3 text-slate-900">Total operating expenses</td>
                <td class="px-4 py-3 text-right tabular-nums">({{ number_format($income['operating_expenses'], 2) }})</td>
            </tr>
            <tr class="border-t-2 border-agri-200 bg-agri-50/50 font-extrabold text-agri-800">
                <td class="px-4 py-4">Net income</td>
                <td class="px-4 py-4 text-right text-lg tabular-nums">{{ number_format($income['net_income'], 2) }}</td>
            </tr>
        </tbody>
    </table>
</div>
