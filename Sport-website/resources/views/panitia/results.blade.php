@php
    $layoutComponent = \Illuminate\Support\Facades\View::exists('components.layouts.app')
        ? 'layouts.app'
        : 'layouts::app';
@endphp

<x-dynamic-component :component="$layoutComponent" title="">
    <div class="mx-auto max-w-5xl space-y-6 px-4 py-8 text-slate-900">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-blue-700">Panel Input Juara</h1>
            </div>
        </div>

        <div class="space-y-4">
            @forelse ($sports as $sport)
                @php
                    $activeMedals = $sport->medals->where('is_active', true);
                    $goldId = $activeMedals->firstWhere('medal_type', 'gold')?->region_id;
                    $silverId = $activeMedals->firstWhere('medal_type', 'silver')?->region_id;
                    $bronzeId = $activeMedals->firstWhere('medal_type', 'bronze')?->region_id;
                @endphp

                <div class="space-y-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $sport->name }}</p>
                            @if ($sport->description)
                                <p class="text-xs text-slate-500">{{ $sport->description }}</p>
                            @endif
                        </div>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium uppercase text-slate-700">
                            {{ $goldId ? 'Sudah Diisi' : 'Belum Diisi' }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('admin.results.update', $sport) }}"
                        class="grid gap-3 sm:grid-cols-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="mb-1 block text-xs font-medium text-amber-700">Juara 1 (Emas)</label>
                            <select name="gold_region_id" required
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                                <option value=""> Pilih </option>
                                @foreach ($regions as $region)
                                    <option value="{{ $region->id }}" @selected((int) $goldId === $region->id)>
                                        {{ $region->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-700">Juara 2 (Perak)</label>
                            <select name="silver_region_id"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                                <option value=""> Kosongkan </option>
                                @foreach ($regions as $region)
                                    <option value="{{ $region->id }}" @selected((int) $silverId === $region->id)>
                                        {{ $region->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-medium text-orange-700">Juara 3 (Perunggu)</label>
                            <select name="bronze_region_id"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                                <option value=""> Kosongkan </option>
                                @foreach ($regions as $region)
                                    <option value="{{ $region->id }}" @selected((int) $bronzeId === $region->id)>
                                        {{ $region->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-end">
                            <button type="submit"
                                class="w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                                Simpan Juara
                            </button>
                        </div>
                    </form>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-1 text-xs text-slate-600">
                        <span>
                            Emas:
                            <strong>{{ $activeMedals->firstWhere('medal_type', 'gold')?->region?->name ?? '-' }}</strong>
                            ·
                            Perak:
                            <strong>{{ $activeMedals->firstWhere('medal_type', 'silver')?->region?->name ?? '-' }}</strong>
                            ·
                            Perunggu:
                            <strong>{{ $activeMedals->firstWhere('medal_type', 'bronze')?->region?->name ?? '-' }}</strong>
                        </span>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-slate-200 bg-white px-4 py-8 text-center text-sm text-slate-500">
                    Belum ada cabang olahraga.
                </div>
            @endforelse
        </div>
    </div>
</x-dynamic-component>
