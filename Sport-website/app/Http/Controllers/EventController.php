<?php

namespace App\Http\Controllers;

use App\Models\MatchGame;
use App\Models\Medal;
use App\Models\Region;
use App\Models\Sport;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class EventController extends Controller
{
    public function home(Request $request): View
    {
        $sportId = $request->integer('sport_id') ?: null;

        $sports = Sport::orderBy('name')->get();

        $highlights = MatchGame::with(['sport', 'regionA', 'regionB'])
            ->when($sportId, fn ($query) => $query->where('sport_id', $sportId))
            ->orderByDesc('scheduled_at')
            ->limit(6)
            ->get();

        return view('event.home', compact('sports', 'sportId', 'highlights'));
    }

    public function matches(Request $request): View
    {
        $sportId = $request->integer('sport_id') ?: null;
        $sports = Sport::orderBy('name')->get();

        $matches = MatchGame::query()
            ->with(['sport', 'regionA', 'regionB'])
            ->when($sportId, fn ($query) => $query->where('sport_id', $sportId))
            ->orderByDesc('scheduled_at')
            ->get();

        $standings = $this->buildStandings();

        return view('event.matches', compact('matches', 'sports', 'sportId', 'standings'));
    }

    public function schedule(?Sport $sport = null): View
    {
        $matches = MatchGame::with(['sport', 'regionA', 'regionB'])
            ->when($sport, fn ($query) => $query->where('sport_id', $sport->id))
            ->orderBy('scheduled_at')
            ->orderBy('id')
            ->get();

        $scheduleDays = $matches
            ->groupBy(fn (MatchGame $match) => $match->scheduled_at?->toDateString() ?? 'unscheduled')
            ->sortKeys()
            ->map(fn (Collection $dayMatches, string $date) => [
                'label' => $date === 'unscheduled'
                    ? 'Jadwal menyusul'
                    : Carbon::parse($date)->locale('id')->translatedFormat('D, j M'),
                'matches' => $dayMatches->values(),
            ])
            ->values();

        return view('event.schedule', [
            'sport' => $sport,
            'scheduleDays' => $scheduleDays,
            'totalMatches' => $matches->count(),
        ]);
    }

    public function about(): View
    {
        $sports = Sport::query()->orderBy('name')->get();

        return view('event.about', compact('sports'));
    }

    private function buildStandings(): Collection
    {
        $medals = Medal::with(['matchGame.sport'])
            ->where('is_active', true)
            ->get();

        $standings = Region::orderBy('name')
            ->get()
            ->map(function (Region $region) use ($medals) {
                $regionMedals = $medals->where('region_id', $region->id);

                $region->gold = $regionMedals->where('medal_type', 'gold')->count();
                $region->silver = $regionMedals->where('medal_type', 'silver')->count();
                $region->bronze = $regionMedals->where('medal_type', 'bronze')->count();
                $region->total = $regionMedals->count();
                $region->matches = $regionMedals->values();

                return $region;
            })
            ->sort(fn (Region $a, Region $b) => [$b->gold, $b->silver, $b->bronze] <=> [$a->gold, $a->silver, $a->bronze])
            ->values();

        $rank = 0;
        $previousKey = null;

        foreach ($standings as $index => $row) {
            $key = "{$row->gold}-{$row->silver}-{$row->bronze}";

            if ($key !== $previousKey) {
                $rank = $index + 1;
                $previousKey = $key;
            }

            $row->rank = $rank;
        }

        return $standings;
    }
}
