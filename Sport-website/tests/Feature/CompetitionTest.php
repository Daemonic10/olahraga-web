<?php

use App\Models\MatchGame;
use App\Models\Medal;
use App\Models\Region;
use App\Models\Sport;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
});

test('admin can update a sport', function () {
    $sport = Sport::create(['name' => 'Badminton']);

    $response = $this->actingAs($this->admin)
        ->put(route('admin.sports.update', $sport), ['name' => 'Bulu Tangkis']);

    $response->assertRedirect()->assertSessionHas('success');
    $this->assertDatabaseHas('sports', ['id' => $sport->id, 'name' => 'Bulu Tangkis']);
});

test('non-admin cannot access panitia pages', function () {
    $user = User::factory()->create(['role' => 'juri']);

    $this->actingAs($user)->get(route('admin.sports.index'))->assertForbidden();
});

test('admin can save match result with notes', function () {
    $sport = Sport::create(['name' => 'Futsal']);
    $regionA = Region::create(['code' => 'A', 'name' => 'Kontingen A']);
    $regionB = Region::create(['code' => 'B', 'name' => 'Kontingen B']);
    $match = MatchGame::create([
        'sport_id' => $sport->id,
        'region_a_id' => $regionA->id,
        'region_b_id' => $regionB->id,
        'title' => 'Final Futsal',
        'stage' => 'final',
    ]);

    $response = $this->actingAs($this->admin)->put(route('admin.results.update', $match), [
        'outcome' => 'win_loss',
        'winner_region_id' => $regionA->id,
        'notes' => 'Menang 3-1',
    ]);

    $response->assertRedirect()->assertSessionHas('success');
    $this->assertDatabaseHas('matches', [
        'id' => $match->id,
        'winner_region_id' => $regionA->id,
        'status' => 'submitted',
        'notes' => 'Menang 3-1',
    ]);
});

test('saving a final result creates medals and shows them in standings', function () {
    $sport = Sport::create(['name' => 'Badminton']);
    $winner = Region::create(['code' => 'A', 'name' => 'Kontingen A']);
    $runnerUp = Region::create(['code' => 'B', 'name' => 'Kontingen B']);
    $match = MatchGame::create([
        'sport_id' => $sport->id,
        'region_a_id' => $winner->id,
        'region_b_id' => $runnerUp->id,
        'title' => 'Final Badminton',
        'stage' => 'final',
        'outcome' => 'win_loss',
        'status' => 'submitted',
    ]);

    $this->actingAs($this->admin)
        ->put(route('admin.results.update', $match), [
            'outcome' => 'win_loss',
            'winner_region_id' => $winner->id,
            'notes' => 'Menang 2-1',
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    expect(Medal::where('match_id', $match->id)->pluck('medal_type', 'region_id')->all())
        ->toBe([$winner->id => 'gold', $runnerUp->id => 'silver']);

    $this->get(route('matches.index'))
        ->assertOk()
        ->assertViewHas('standings', function ($standings) use ($winner) {
            $row = $standings->firstWhere('id', $winner->id);

            return $row->gold === 1 && $row->silver === 0 && $row->total === 1;
        });

    $this->actingAs($this->admin)
        ->put(route('admin.results.update', $match), [
            'outcome' => 'win_loss',
            'winner_region_id' => $runnerUp->id,
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    expect(Medal::where('match_id', $match->id)->pluck('medal_type', 'region_id')->all())
        ->toBe([$runnerUp->id => 'gold', $winner->id => 'silver']);
});

test('guest is redirected from panitia pages', function () {
    $this->get(route('admin.sports.index'))->assertRedirect(route('login'));
});

test('admin can open all panitia pages', function () {
    $this->actingAs($this->admin);

    foreach ([
        route('admin.sports.index'),
        route('admin.regions.index'),
        route('admin.matches.index'),
        route('admin.results.index'),
        route('admin.comments.index'),
    ] as $url) {
        $this->get($url)->assertOk();
    }
});

test('public event pages render tournament data', function () {
    $sport = Sport::create(['name' => 'Futsal']);
    $regionA = Region::create(['code' => 'A', 'name' => 'Kontingen A']);
    $regionB = Region::create(['code' => 'B', 'name' => 'Kontingen B']);

    MatchGame::create([
        'sport_id' => $sport->id,
        'region_a_id' => $regionA->id,
        'region_b_id' => $regionB->id,
        'title' => 'Final Futsal',
        'stage' => 'final',
        'scheduled_at' => now(),
    ]);

    $this->get(route('home'))->assertOk()->assertSee('Futsal');

    $this->get(route('matches.index'))
        ->assertOk()
        ->assertSee('Klasemen sementara');

    $this->get(route('matches.index', ['sport_id' => $sport->id]))
        ->assertOk()
        ->assertSee('Klasemen sementara');

    $this->get(route('about'))
        ->assertOk()
        ->assertSee('Futsal');
});

test('schedule page follows selected sport and groups matches by date', function () {
    $sport = Sport::create(['name' => 'Estafet Run']);
    $otherSport = Sport::create(['name' => 'Futsal']);
    $regionA = Region::create(['code' => 'R9', 'name' => 'Region 9 Bandung']);
    $regionB = Region::create(['code' => 'R8', 'name' => 'Region 8 Jakarta 3']);
    $regionC = Region::create(['code' => 'R10', 'name' => 'Region 10 Semarang']);
    $regionD = Region::create(['code' => 'R5', 'name' => 'Region 5 Surabaya']);

    MatchGame::create([
        'sport_id' => $sport->id,
        'region_a_id' => $regionA->id,
        'region_b_id' => $regionB->id,
        'winner_region_id' => $regionA->id,
        'title' => 'Round 1 - Qualification Heat 1',
        'stage' => 'group',
        'venue' => 'BRI LaN Stadium Fatmawati',
        'status' => 'submitted',
        'scheduled_at' => '2026-11-19 07:00:00',
    ]);

    MatchGame::create([
        'sport_id' => $otherSport->id,
        'region_a_id' => $regionC->id,
        'region_b_id' => $regionD->id,
        'title' => 'Final Futsal',
        'stage' => 'final',
        'status' => 'scheduled',
        'scheduled_at' => '2026-11-20 09:00:00',
    ]);

    $this->get(route('matches.schedule', $sport))
        ->assertOk()
        ->assertSee('Jadwal Pertandingan Estafet Run')
        ->assertSee('Kam, 19 Nov')
        ->assertSee('Round 1 - Qualification Heat 1')
        ->assertSee('Region 9 Bandung')
        ->assertSee('07:00 WIB')
        ->assertSee('BRI LaN Stadium Fatmawati')
        ->assertSee('Selesai')
        ->assertDontSee('Final Futsal');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee(route('matches.schedule', $sport), false);

    $this->get(route('matches.schedule'))
        ->assertOk()
        ->assertSee('Jadwal Pertandingan')
        ->assertSee('Final Futsal');
});
