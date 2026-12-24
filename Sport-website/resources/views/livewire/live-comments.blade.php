<section class="space-y-4">
    <div class="flex items-center gap-3">
        <span class="h-7 w-1 rounded-full bg-sky-700"></span>
        <h2 class="text-2xl font-bold text-blue-700">Live comment</h2>
    </div>

    <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
        <div class="h-full rounded-3xl border border-white/10 bg-white p-6 lg:col-span-5">
            <h3 class="mb-4 text-base font-bold text-black">Kirim dukungan</h3>

            <form wire:submit="send" class="space-y-3">
                <div>
                    <input type="text" wire:model="author_name" placeholder="Masukkan nama"
                        class="w-full rounded-2xl border border-slate-600 bg-white px-4 py-3 text-sm text-black placeholder:text-slate-500 focus:border-sky-400 focus:outline-none">
                    @error('author_name')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <textarea wire:model="message" rows="4" placeholder="Masukkan komentar"
                        class="w-full resize-y rounded-2xl border border-slate-600 bg-white px-4 py-3 text-sm text-black placeholder:text-slate-500 focus:border-sky-400 focus:outline-none"></textarea>
                    @error('message')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="rounded-full bg-sky-700 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-400">
                    Kirim
                </button>
            </form>
        </div>

        <div class="max-h-[430px] space-y-3 overflow-y-auto pr-1 lg:col-span-7">
            @forelse ($comments as $comment)
                <div wire:key="comment-{{ $comment->id }}"
                    class="rounded-2xl border border-white/10 bg-white px-5 py-4">
                    <p class="text-sm font-bold text-sky-700">
                        {{ $comment->author_name }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-400">
                        {{ $comment->created_at?->format('d/m/Y H:i') ?? $comment->created_at?->diffForHumans() }}
                    </p>
                    <p class="mt-2 text-sm text-slate-600">
                        {{ $comment->message }}
                    </p>
                </div>
            @empty
                <div class="rounded-2xl border border-white/10 bg-white px-5 py-10 text-center text-xs text-black">
                    Belum ada komentar.
                </div>
            @endforelse
        </div>
    </div>
</section>
