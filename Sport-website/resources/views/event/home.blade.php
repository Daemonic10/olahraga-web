<x-layouts::app title="">
    <div class="mx-auto max-w-6xl space-y-8 px-4 py-8">
        <div class="flex items-center justify-center rounded-2xl border border-white/10 p-6">
            <div class="flex w-full flex-col items-center justify-center gap-6 md:flex-row md:gap-8">
                <h1 class="flex justify-center">
                    <img class="h-auto w-56 object-contain sm:w-64"
                        src="{{ asset('images/hero-image-2-transparent.png') }}" alt="Brilian Sportacular">
                </h1>
                <h1 class="flex justify-center">
                    <img class="h-auto w-56 object-contain sm:w-64"
                        src="{{ asset('images/logo-briliansportartcular.png') }}" alt="Brilian Sportacular">
                </h1>
            </div>
        </div>

        <section class="space-y-4">
            <div class="flex items-center gap-3">
                <span class="h-7 w-1 rounded-full bg-blue-700"></span>
                <h2 class="text-2xl font-bold text-blue-700">Live streaming</h2>
            </div>

            <div class="rounded-full border border-slate-200 bg-white px-6 py-4 text-sm text-slate-600 shadow-sm">
                Belum ada siaran langsung hari ini.
            </div>
        </section>

        <section class="space-y-4">
            <div class="flex items-center gap-3">
                <span class="h-7 w-1 rounded-full bg-blue-700"></span>
                <h2 class="text-2xl font-bold text-blue-700">Jadwal pertandingan</h2>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
                @forelse ($sports as $sport)
                    <a href="{{ route('matches.schedule', $sport) }}"
                        class="group flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-3 py-2.5 shadow-sm transition hover:border-blue-300 hover:shadow">
                        <div class="flex min-w-0 items-center gap-3">
                            <div
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-white">
                                <span class="text-sm font-bold">{{ strtoupper(substr($sport->name, 0, 1)) }}</span>
                            </div>

                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-blue-950 group-hover:text-blue-600">
                                    {{ $sport->name }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    Olahraga
                                </p>
                            </div>
                        </div>

                        <span
                            class="pr-2 text-lg text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-blue-600">
                            &rsaquo;
                        </span>
                    </a>
                @empty
                    <div
                        class="col-span-full rounded-2xl border border-slate-200 bg-white px-6 py-4 text-sm text-slate-500">
                        Belum ada cabang olahraga.
                    </div>
                @endforelse
            </div>
        </section>

        <section class="space-y-4">
            <div class="flex items-center gap-3">
                <span class="h-7 w-1 rounded-full bg-sky-700"></span>
                <h2 class="text-2xl font-bold text-blue-700">Untuk kamu yang ketinggalan</h2>
            </div>

            <div class="rounded-3xl border border-slate-300 bg-white p-5 sm:p-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($highlights as $match)
                        @php
                            $sportName = $match->sport?->name ?? 'Pertandingan';
                            $regionA = $match->regionA?->name;
                            $regionB = $match->regionB?->name;
                            $matchup = $regionA && $regionB ? "{$regionA} vs {$regionB}" : $regionA ?? $regionB;
                            $scheduledAt = $match->scheduled_at?->locale('id')->translatedFormat('l, d F Y') ?? '-';
                        @endphp

                        <a href="https://www.youtube.com/"
                            class="group block overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-0.5">
                            <div
                                class="relative flex aspect-video items-center justify-center overflow-hidden rounded-2xl border-8 border-sky-600 bg-white">
                                <img src="{{ asset('images/hero-image-2-transparent.png') }}" alt="{{ $sportName }}"
                                    class="max-h-full w-auto object-contain transition duration-300 group-hover:scale-105">
                            </div>

                            <div class="px-4 py-3.5 shadow-2xl">
                                <p class="truncate text-sm font-bold text-black">
                                    {{ $sportName }}
                                </p>
                                <p class="mt-0.5 truncate text-xs text-black">
                                    {{ $matchup ? $matchup . ' · ' : '' }}{{ $scheduledAt }}
                                </p>
                            </div>
                        </a>
                    @empty
                        <div
                            class="col-span-full rounded-2xl border border-white/10 py-10 text-center text-sm text-slate-400">
                            Belum ada pertandingan yang bisa ditampilkan.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="space-y-4">
            <div class="flex items-center gap-3">
                <span class="h-7 w-1 rounded-full bg-blue-700"></span>
                <h2 class="text-2xl font-bold text-blue-700">Dokumentasi</h2>
            </div>

            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                @forelse ($sports as $sport)
                    @php
                        $isBlue = $loop->index % 2 === 0;
                    @endphp

                    <a href="https://drive.google.com/drive/folders/1xJ7e4s6jaiBHqxtty4hLEUSM7_XpKvNX?hl=ID"
                        class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-blue-700 hover:shadow-md">
                        <div
                            class="relative flex aspect-square items-end justify-center overflow-hidden p-3 {{ $isBlue ? 'bg-blue-700' : 'bg-slate-50' }}">
                            <span
                                class="self-center text-3xl font-extrabold {{ $isBlue ? 'text-white' : 'text-blue-700' }}">
                                {{ strtoupper(substr($sport->name, 0, 1)) }}
                            </span>
                        </div>

                        <div class="border-t border-slate-100 bg-white px-3.5 py-2.5">
                            <p class="truncate text-xs font-bold text-slate-900">
                                {{ $sport->name }}
                            </p>
                        </div>
                    </a>
                @empty
                    <div
                        class="col-span-full rounded-2xl border border-dashed border-slate-200 py-8 text-center text-sm text-slate-500">
                        Belum ada dokumentasi cabang olahraga.
                    </div>
                @endforelse
            </div>
        </section>

        <div class="space-y-4">
            <h2 class="text-lg font-semibold text-white">Live Comment</h2>
            <livewire:live-comments :sport-id="$sportId" />
        </div>
    </div>
</x-layouts::app>
