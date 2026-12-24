<?php

namespace App\Http\Controllers;

use App\Models\Medal;
use App\Models\Region;
use App\Models\Sport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MatchResultController extends Controller
{
    public function index(): View
    {
        $sports = Sport::query()
            ->with(['medals' => fn ($query) => $query->where('is_active', true)->with('region')])
            ->orderBy('name')
            ->get();

        $regions = Region::orderBy('name')->get();

        return view('panitia.results', compact('sports', 'regions'));
    }

    public function update(Request $request, Sport $sport): RedirectResponse
    {
        $validated = $request->validate([
            'gold_region_id' => ['required', 'integer', 'exists:regions,id'],
            'silver_region_id' => ['nullable', 'integer', 'exists:regions,id'],
            'bronze_region_id' => ['nullable', 'integer', 'exists:regions,id'],
        ]);

        $picks = [
            'gold' => $validated['gold_region_id'],
            'silver' => $validated['silver_region_id'] ?? null,
            'bronze' => $validated['bronze_region_id'] ?? null,
        ];

        $filled = array_values(array_filter($picks));
        if (count($filled) !== count(array_unique($filled))) {
            return back()
                ->withErrors(['bronze_region_id' => 'Juara 1, 2, dan 3 harus kontingen yang berbeda.'])
                ->withInput();
        }

        DB::transaction(function () use ($sport, $picks) {
            Medal::query()
                ->where('sport_id', $sport->id)
                ->whereNull('match_id')
                ->update(['is_active' => false]);

            foreach ($picks as $type => $regionId) {
                if (! $regionId) {
                    continue;
                }

            Medal::create([
                'sport_id' => $sport->id,
                'match_id' => null,
                'region_id' => $regionId,
                'medal_type' => $type,
                'is_active' => true,
            ]);

            }
        });

        return back()->with('success', "Juara cabor {$sport->name} berhasil disimpan.");
    }
}
