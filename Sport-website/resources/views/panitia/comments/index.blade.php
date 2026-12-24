<x-layouts::app title="">
    <div class="mx-auto max-w-5xl space-y-6 px-4 py-8">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-black">Moderasi Komentar</h1>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-emerald-500/30 bg-white px-4 py-3 text-sm text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="divide-y divide-white/10 rounded-xl border border-white/10 bg-white">
            @forelse ($comments as $comment)
                <div class="flex items-start justify-between gap-4 px-4 py-3">
                    <div class="space-y-1">
                        <div class="text-xs text-slate-400">
                            {{ $comment->author_name }} · {{ $comment->created_at?->diffForHumans() }}
                        </div>
                        <p class="text-sm text-black">{{ $comment->message }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}"
                        onsubmit="return confirm('Hapus komentar ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="rounded-lg bg-rose-200 px-3 py-1.5 text-xs text-red-900 hover:bg-rose-500/30">Hapus</button>
                    </form>
                </div>
            @empty
                <div class="px-4 py-6 text-center text-sm text-slate-400">Belum ada komentar.</div>
            @endforelse
        </div>
    </div>
</x-layouts::app>
