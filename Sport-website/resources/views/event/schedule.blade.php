<x-layouts::app :title="'Jadwal Pertandingan ' . ($sport?->name ?? 'Sport Event')">
    <div class="w-full py-10">
        <div class="mx-auto max-w-6xl px-4">
            <h1
                class="text-3xl font-extrabold tracking-tight text-blue-700 sm:text-4xl lg:text-[2.75rem] lg:leading-tight">
                Jadwal Pertandingan {{ $sport?->name }}
            </h1>

            @forelse ($scheduleDays as $day)
                <section class="mt-8 space-y-5">
                    <span
                        class="inline-flex rounded-2xl bg-blue-700 px-5 py-2.5 text-base font-bold text-white shadow-md sm:text-lg">
                        {{ $day['label'] }}
                    </span>

                    <div class="overflow-hidden rounded-2xl border border-slate-300 bg-white shadow-sm">
                        <div
                            class="border-b border-slate-300 bg-slate-100 px-4 py-2.5 text-center text-sm font-medium text-slate-600">
                            {{ $sport?->name ?? 'Semua cabang' }} &middot; {{ $totalMatches }} pertandingan
                        </div>

                        <div class="divide-y divide-slate-300">
                            @foreach ($day['matches'] as $match)
                                @php
                                    $winnerId = $match->winner_region_id;
                                    $completed =
                                        in_array($match->status, ['submitted', 'completed', 'finished'], true) ||
                                        $winnerId !== null;
                                    $isOngoing = $match->status === 'ongoing';
                                    $statusLabel = match (true) {
                                        $completed => 'Selesai',
                                        $isOngoing => 'Sedang berlangsung',
                                        $match->scheduled_at === null => 'Jadwal menyusul',
                                        default => 'Akan datang',
                                    };
                                    $statusDot = match (true) {
                                        $completed => 'bg-slate-500',
                                        $isOngoing => 'bg-emerald-500',
                                        default => 'bg-blue-600',
                                    };
                                    $teams = collect([
                                        [
                                            'region' => $match->regionA,
                                            'is_winner' => $winnerId !== null && $winnerId === $match->region_a_id,
                                        ],
                                        [
                                            'region' => $match->regionB,
                                            'is_winner' => $winnerId !== null && $winnerId === $match->region_b_id,
                                        ],
                                    ])->filter(fn($team) => $team['region'] !== null);
                                @endphp

                                <article class="grid grid-cols-1 md:grid-cols-[minmax(0,1fr)_13rem]">
                                    <div class="px-4 py-4 sm:px-5">
                                        <h2
                                            class="text-base font-extrabold uppercase leading-snug text-slate-950 sm:text-lg">
                                            {{ $match->title }}
                                        </h2>

                                        <div class="mt-2.5 flex flex-wrap items-center gap-2">
                                            @foreach ($teams as $team)
                                                @php
                                                    $highlighted =
                                                        $winnerId !== null ? $team['is_winner'] : !$completed;
                                                @endphp
                                                <span
                                                    class="inline-flex items-center gap-1 rounded-full px-3 py-1.5 text-xs font-semibold {{ $highlighted ? 'bg-blue-700 text-white' : 'bg-slate-100 text-slate-700' }}">
                                                    @if ($team['is_winner'])
                                                        <span aria-hidden="true">&#10003;</span>
                                                    @endif
                                                    {{ $team['region']->name }}
                                                </span>
                                            @endforeach
                                        </div>

                                        <div
                                            class="mt-3 flex items-center gap-2 rounded-full bg-slate-100 px-4 py-2 text-xs font-medium text-slate-600">
                                            <span class="h-2 w-2 rounded-full {{ $statusDot }}"></span>
                                            {{ $statusLabel }}
                                        </div>
                                    </div>

                                    <div
                                        class="flex flex-col items-center justify-center gap-1.5 bg-blue-700 px-4 py-4 text-center text-white">
                                        <p class="text-sm font-semibold">Mulai</p>
                                        <p
                                            class="inline-flex items-center gap-1.5 rounded-full border border-white/40 px-3 py-1 text-sm font-bold">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="2" stroke="currentColor" class="h-4 w-4"
                                                aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                            {{ $match->scheduled_at?->format('H:i') ?? '--:--' }} WIB
                                        </p>
                                        <p
                                            class="flex items-center justify-center gap-1 text-[11px] leading-snug text-white/90">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="2" stroke="currentColor" class="h-4 w-4 shrink-0"
                                                aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                            </svg>
                                            <span>{{ $match->venue ?? 'Venue belum ditentukan' }}</span>
                                        </p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>
            @empty
                <div class="mt-8 rounded-2xl border border-slate-300 bg-white px-6 py-12 text-center shadow-sm">
                    <p class="text-base font-semibold text-slate-700">Belum ada jadwal pertandingan.</p>
                    <p class="mt-1 text-sm text-slate-500">
                        Jadwal untuk cabang olahraga ini akan segera ditampilkan.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</x-layouts::app>
