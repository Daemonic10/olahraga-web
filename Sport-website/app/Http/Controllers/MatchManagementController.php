<?php

namespace App\Http\Controllers;

use App\Models\MatchGame;
use App\Models\Region;
use App\Models\Sport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MatchManagementController extends Controller
{
    public function index(): View
    {
        $matches = MatchGame::with(['sport', 'regionA', 'regionB'])->orderByDesc('scheduled_at')->get();
        $sports = Sport::orderBy('name')->get();
        $regions = Region::orderBy('name')->get();

        return view('panitia.matches.index', compact('matches', 'sports', 'regions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'sport_id' => ['required', 'exists:sports,id'],
            'region_a_id' => ['required', 'different:region_b_id', 'exists:regions,id'],
            'region_b_id' => ['required', 'exists:regions,id'],
            'stage' => ['required', Rule::in(['group', 'quarterfinal', 'semifinal', 'final'])],
            'venue' => ['nullable', 'string', 'max:255'],
            'scheduled_date' => ['nullable', 'required_with:scheduled_time', 'date_format:Y-m-d'],
            'scheduled_time' => ['nullable', 'required_with:scheduled_date', 'date_format:H:i'],
        ]);

        $scheduledAt = null;

        if ($request->filled('scheduled_date')) {
            $scheduledAt = $data['scheduled_date'].' '.$data['scheduled_time'];
        }

        unset($data['scheduled_date'], $data['scheduled_time']);

        MatchGame::create($data + [
            'scheduled_at' => $scheduledAt,
            'status' => 'scheduled',
        ]);

        return back()->with('success', 'Jadwal pertandingan berhasil dibuat.');
    }

    public function update(Request $request, MatchGame $matchGame): RedirectResponse
    {

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'stage' => ['required', Rule::in(['group', 'quarterfinal', 'semifinal', 'final'])],
            'venue' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['scheduled', 'ongoing', 'submitted'])],
            'scheduled_at' => ['nullable', 'date'],
        ]);

        $matchGame->update($data);

        return back()->with('success', 'Jadwal pertandingan berhasil diubah.');
    }

    public function destroy(MatchGame $matchGame): RedirectResponse
    {

        $matchGame->delete();

        return back()->with('success', 'Jadwal pertandingan berhasil dihapus.');
    }
}
