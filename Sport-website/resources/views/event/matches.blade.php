<x-layouts::app title="">
    <div class="mx-auto max-w-6xl px-4 py-10">
        <section x-data="{ selected: null }" class="space-y-4">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <span class="h-7 w-1 rounded-full bg-blue-600"></span>
                    <h1 class="text-2xl font-bold text-blue-700">Klasemen sementara</h1>
                </div>
                <p class="text-xs text-slate-600">
                    Peringkat otomatis mengikuti <strong class="text-slate-900">standar Olympic</strong>: emas &rarr;
                    perak &rarr; perunggu
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                <span
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 shadow-sm">
                    <span
                        class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-amber-300 font-bold text-black">1</span>
                    <strong class="text-slate-900">Emas</strong>
                    <span class="text-slate-500">Juara 1</span>
                </span>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 shadow-sm">
                    <span
                        class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-slate-300 font-bold text-black">2</span>
                    <strong class="text-slate-900">Perak</strong>
                    <span class="text-slate-500">Juara 2</span>
                </span>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 shadow-sm">
                    <span
                        class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-orange-300 font-bold text-black">3</span>
                    <strong class="text-slate-900">Perunggu</strong>
                    <span class="text-slate-500">Juara 3</span>
                </span>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-xs text-slate-500">
                            <th class="w-14 px-4 py-3">#</th>
                            <th class="px-4 py-3">Unit kerja</th>
                            <th class="w-20 px-2 py-3 text-center">Emas</th>
                            <th class="w-20 px-2 py-3 text-center">Perak</th>
                            <th class="w-20 px-2 py-3 text-center">Perunggu</th>
                            <th class="w-20 px-4 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($standings as $row)
                            @php
                                $medalLabels = ['gold' => 'Emas', 'silver' => 'Perak', 'bronze' => 'Perunggu'];
                                $detailPayload = [
                                    'name' => $row->name,
                                    'rank' => $row->rank,
                                    'gold' => $row->gold,
                                    'silver' => $row->silver,
                                    'bronze' => $row->bronze,
                                    'total' => $row->total,
                                    'items' => $row->matches
                                        ->map(
                                            fn($medal) => [
                                                'sport' => $medal->matchGame?->sport?->name ?? 'Pertandingan',
                                                'medal' => $medalLabels[$medal->medal_type] ?? $medal->medal_type,
                                            ],
                                        )
                                        ->values(),
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50">
                                <td
                                    class="border-l-4 {{ $row->total > 0 ? 'border-blue-600' : 'border-transparent' }} px-4 py-3 font-bold text-slate-900">
                                    {{ $row->rank }}
                                </td>
                                <td class="px-4 py-3">
                                    <button type="button" class="text-left">
                                        <span
                                            class="block font-bold uppercase text-slate-900 hover:text-blue-700">{{ $row->name }}</span>
                                    </button>
                                </td>
                                <td class="px-2 py-3 text-center font-semibold text-slate-900">
                                    {{ $row->gold > 0 ? $row->gold : '-' }}
                                </td>
                                <td class="px-2 py-3 text-center font-semibold text-slate-900">
                                    {{ $row->silver > 0 ? $row->silver : '-' }}
                                </td>
                                <td class="px-2 py-3 text-center font-semibold text-slate-900">
                                    {{ $row->bronze > 0 ? $row->bronze : '-' }}
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-blue-700">
                                    {{ $row->total }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                                    Belum ada data klasemen medali.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <template x-if="selected !== null">
                <div @click.self="selected = null"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
                    <div
                        class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-5 text-slate-900 shadow-lg">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold text-blue-600" x-text="'Peringkat #' + selected.rank">
                                </p>
                                <h3 class="text-lg font-bold" x-text="selected.name"></h3>
                            </div>
                            <button type="button" @click="selected = null"
                                class="px-2 py-1 text-slate-500 hover:text-slate-900">&times;</button>
                        </div>

                        <div class="mt-4 grid grid-cols-3 gap-2 text-center text-xs">
                            <div class="rounded-xl bg-slate-100 p-2.5">
                                <p class="text-slate-500">Emas</p>
                                <p class="mt-1 text-base font-bold text-amber-700" x-text="selected.gold"></p>
                            </div>
                            <div class="rounded-xl bg-slate-100 p-2.5">
                                <p class="text-slate-500">Perak</p>
                                <p class="mt-1 text-base font-bold text-slate-800" x-text="selected.silver"></p>
                            </div>
                            <div class="rounded-xl bg-slate-100 p-2.5">
                                <p class="text-slate-500">Perunggu</p>
                                <p class="mt-1 text-base font-bold text-orange-700" x-text="selected.bronze"></p>
                            </div>
                        </div>

                        <div class="mt-4 max-h-48 space-y-2 overflow-y-auto text-xs">
                            <template x-for="(item, idx) in selected.items" :key="idx">
                                <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2">
                                    <span x-text="item.sport"></span>
                                    <span class="font-semibold text-blue-700" x-text="item.medal"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </section>
    </div>
</x-layouts::app>
