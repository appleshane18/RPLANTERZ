<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\FixedAsset;
use App\Services\AccountingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FixedAssetController extends Controller
{
    public function index(): View
    {
        $assets = FixedAsset::query()
            ->with('branch')
            ->orderByDesc('acquisition_date')
            ->get();

        $branches = Branch::orderBy('branch_name')->get();

        return view('owner.fixed-assets', [
            'active' => 'fixed-assets',
            'assets' => $assets,
            'branches' => $branches,
        ]);
    }

    public function store(Request $request, AccountingService $accounting): RedirectResponse
    {
        $data = $request->validate([
            'branch_id' => ['required', 'integer', 'exists:branches,branch_id'],
            'asset_name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:land,building,vehicle,equipment'],
            'acquisition_cost' => ['required', 'numeric', 'min:0.01'],
            'acquisition_date' => ['required', 'date'],
            'useful_life_years' => ['nullable', 'integer', 'min:0'],
            'salvage_value' => ['nullable', 'numeric', 'min:0'],
        ]);

        $cost = round((float) $data['acquisition_cost'], 2);
        $salvage = round((float) ($data['salvage_value'] ?? 0), 2);
        $years = (int) ($data['useful_life_years'] ?? 0);
        $monthly = $years > 0 ? round(($cost - $salvage) / ($years * 12), 2) : 0.0;

        $asset = FixedAsset::create([
            'branch_id' => $data['branch_id'],
            'asset_name' => $data['asset_name'],
            'category' => $data['category'],
            'acquisition_cost' => $cost,
            'acquisition_date' => $data['acquisition_date'],
            'useful_life_years' => $years ?: null,
            'salvage_value' => $salvage,
            'monthly_depreciation' => $monthly,
            'accumulated_depreciation' => 0,
            'net_book_value' => $cost,
            'status' => 'active',
        ]);

        $accounting->postFixedAssetAcquisition($asset);

        return back()->with('success', 'Fixed asset recorded and acquisition posted.');
    }

    public function dispose(FixedAsset $asset): RedirectResponse
    {
        if ($asset->status === 'terminated') {
            return back()->with('success', 'Asset is already disposed.');
        }

        $asset->update([
            'status' => 'terminated',
            'termination_date' => now()->toDateString(),
        ]);

        return back()->with('success', 'Asset marked as disposed/terminated.');
    }

    public function runDepreciation(AccountingService $accounting): RedirectResponse
    {
        $date = now()->toDateString();
        $count = 0;

        DB::transaction(function () use ($accounting, $date, &$count) {
            $assets = FixedAsset::query()
                ->where('status', 'active')
                ->where('category', '!=', 'land')
                ->where('useful_life_years', '>', 0)
                ->lockForUpdate()
                ->get();

            foreach ($assets as $asset) {
                $salvage = (float) $asset->salvage_value;
                $nbv = (float) $asset->net_book_value;
                $maxDep = max(round($nbv - $salvage, 2), 0);
                $amount = min((float) $asset->monthly_depreciation, $maxDep);

                if ($amount <= 0) {
                    continue;
                }

                $asset->accumulated_depreciation = round((float) $asset->accumulated_depreciation + $amount, 2);
                $asset->net_book_value = round($nbv - $amount, 2);
                $asset->save();

                $accounting->postDepreciation($asset, $date, $amount);
                $count++;
            }
        });

        return back()->with('success', "Posted monthly depreciation for {$count} asset(s).");
    }
}