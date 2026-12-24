<x-layouts::app title="">
    <div class="mx-auto max-w-6xl space-y-6 px-4 py-8">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-black">Kelola Jadwal Pertandingan</h1>
        </div>

        @if (session('success'))
            <div
                class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.matches.store') }}"
            class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
            @csrf
            <input type="text" name="title" value="{{ old('title') }}" required
                placeholder="Judul (mis. Final Futsal)"
                class="rounded-lg border border-white/15 bg-slate-950 px-3 py-2 text-sm text-white">
            <select name="sport_id" required
                class="rounded-lg border border-white/15 bg-slate-950 px-3 py-2 text-sm text-white">
                <option value="">Pilih Cabor</option>
                @foreach ($sports as $sport)
                    <option value="{{ $sport->id }}" @selected(old('sport_id') == $sport->id)>{{ $sport->name }}</option>
                @endforeach
            </select>
            <select name="region_a_id" required
                class="rounded-lg border border-white/15 bg-slate-950 px-3 py-2 text-sm text-white">
                <option value="">TIM A</option>
                @foreach ($regions as $region)
                    <option value="{{ $region->id }}" @selected(old('region_a_id') == $region->id)>{{ $region->code }} -
                        {{ $region->name }}</option>
                @endforeach
            </select>
            <select name="region_b_id" required
                class="rounded-lg border border-white/15 bg-slate-950 px-3 py-2 text-sm text-white">
                <option value="">TIM B</option>
                @foreach ($regions as $region)
                    <option value="{{ $region->id }}" @selected(old('region_b_id') == $region->id)>{{ $region->code }} -
                        {{ $region->name }}</option>
                @endforeach
            </select>
            <select name="stage" required
                class="rounded-lg border border-white/15 bg-slate-950 px-3 py-2 text-sm text-white">
                @foreach (['group' => 'Group', 'quarterfinal' => 'Quarterfinal', 'semifinal' => 'Semifinal', 'final' => 'Final'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('stage') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <input type="text" name="venue" value="{{ old('venue') }}" placeholder="Venue (opsional)"
                class="rounded-lg border border-white/15 bg-slate-950 px-3 py-2 text-sm text-white">
            <div class="grid grid-cols-2 gap-2">
                <input type="date" name="scheduled_date" value="{{ old('scheduled_date') }}"
                    class="rounded-lg border border-white/15 bg-slate-950 px-3 py-2 text-sm text-white">
                <input type="time" name="scheduled_time" value="{{ old('scheduled_time') }}"
                    class="rounded-lg border border-white/15 bg-slate-950 px-3 py-2 text-sm text-white">
            </div>

            <button type="submit"
                class="rounded-lg bg-sky-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-sky-400">
                Buat Jadwal
            </button>
        </form>

        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-xs uppercase text-black">
                    <tr>
                        <th class="px-4 py-3">Pertandingan</th>
                        <th class="px-4 py-3">Cabor</th>
                        <th class="px-4 py-3">Kontingen</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($matches as $match)
                        @php
                            $goldRegion = $match->medals?->where('is_active', true)->firstWhere('medal_type', 'gold')
                                ?->region;
                        @endphp
                        <tr>
                            <td class="px-4 py-3 font-medium text-black">
                                <div>{{ $match->title }}</div>
                                @if ($goldRegion)
                                    <div class="text-xs font-normal text-amber-700">Juara 1: {{ $goldRegion->name }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $match->sport?->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $match->regionA?->code }} vs
                                {{ $match->regionB?->code }}</td>
                            <td class="px-4 py-3 text-xs uppercase text-slate-600">{{ $match->status }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('admin.matches.destroy', $match) }}"
                                    class="inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="rounded bg-rose-500/20 px-2.5 py-1 text-xs font-medium text-rose-900 hover:bg-rose-500/30">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-slate-400">Belum ada jadwal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts::app>
