<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\JournalEntry;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JournalController extends Controller
{
    public function index(Request $request): View
    {
        $entries = JournalEntry::query()
            ->with(['lines.account'])
            ->when($request->filled('from'), fn ($q) => $q->whereDate('entry_date', '>=', $request->query('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('entry_date', '<=', $request->query('to')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->query('search').'%';
                $q->where(function ($inner) use ($term) {
                    $inner->where('description', 'like', $term)
                        ->orWhere('entry_number', 'like', $term);
                });
            })
            ->orderByDesc('entry_date')
            ->orderByDesc('entry_id')
            ->paginate(20)
            ->withQueryString();

        return view('owner.journal', [
            'active' => 'journal',
            'entries' => $entries,
            'filters' => $request->only(['from', 'to', 'search']),
        ]);
    }
}