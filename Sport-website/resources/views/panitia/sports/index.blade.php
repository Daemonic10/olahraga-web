<x-layouts::app title="">
    <div class="mx-auto max-w-4xl space-y-6 px-4 py-8">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-black">Kelola Cabang Olahraga</h1>
        </div>

        <form method="POST" action="{{ route('admin.sports.store') }}"
            class="flex gap-2 rounded-xl border border-white/10 bg-white p-4">
            @csrf
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama cabor"
                class="flex-1 rounded-lg border border-white/15 bg-slate-950 px-3 py-2 text-sm text-white">
            <button type="submit"
                class="rounded-lg bg-sky-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-sky-400">
                Tambah
            </button>
        </form>

        <div class="divide-y divide-white/10 rounded-xl border border-white/10 bg-white">
            @forelse ($sports as $sport)
                <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">
                    <form method="POST" action="{{ route('admin.sports.update', $sport) }}"
                        class="flex flex-1 items-center gap-2">
                        @csrf
                        @method('PUT')
                        <input type="text" name="name" value="{{ $sport->name }}" required
                            class="w-full max-w-sm rounded-lg border border-white/15 bg-slate-950 px-3 py-1.5 text-sm text-white">
                        <button type="submit"
                            class="rounded-lg border border-white/15 px-3 py-1.5 text-xs text-slate-900 hover:bg-sky-500">
                            Simpan
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.sports.destroy', $sport) }}"
                        onsubmit="return confirm('Hapus cabor ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="rounded-lg bg-rose-500/20 px-3 py-1.5 text-xs text-rose-900 hover:bg-rose-500/30">
                            Hapus
                        </button>
                    </form>
                </div>
            @empty
                <div class="px-4 py-6 text-center text-sm text-slate-400">Belum ada cabang olahraga.</div>
            @endforelse
        </div>
    </div>
</x-layouts::app>
