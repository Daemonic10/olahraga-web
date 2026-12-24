<x-layouts::app title="">
    <div class="mx-auto max-w-6xl space-y-12 px-4 py-10 text-slate-900">
        <section class="space-y-6">
            <h1 class="text-2xl font-bold text-blue-700 sm:text-3xl">Tentang</h1>

            <div class="grid grid-cols-1 items-center gap-8 md:grid-cols-12">
                <div class="md:col-span-5">
                    <div class="overflow-hidden rounded-3xl shadow-sm">
                        <img src="{{ asset('images/hero-image-2-transparent.png') }}"
                            alt="Insan BRILiaN Brilian Sportacular 2026" class="h-full w-full object-cover">
                    </div>
                </div>

                <div class="space-y-4 md:col-span-7">
                    <img src="{{ asset('images/logo-briliansportartcular.png') }}" alt="Brilian Sportacular"
                        class="h-20 w-auto object-contain sm:h-24">

                    <p class="max-w-xl text-sm leading-relaxed text-slate-700 sm:text-base">
                        Brilian Sportacular 2026 merupakan ajang olahraga dan seni terbesar bagi Insan BRILiaN di
                        seluruh Indonesia. Melalui kompetisi yang menjunjung sportivitas dan sebagai ruang berekspresi,
                        ajang ini menjadi kesempatan untuk saling mengenal, mempererat komunikasi dan kolaborasi lintas
                        unit kerja, serta menjaring talenta di bidang olahraga dan seni.
                    </p>

                    <p class="text-sm font-medium text-blue-700">
                        15 – 20 November 2026
                    </p>
                </div>
            </div>
        </section>

        <section class="space-y-5">
            <h2 class="text-xl font-bold text-blue-700 sm:text-2xl">
                {{ $sports->count() }} cabang yang dipertandingkan
            </h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($sports as $sport)
                    <div
                        class="flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm ">
                        <span class="text-center text-sm font-semibold text-slate-900">{{ $sport->name }}</span>
                    </div>
                @empty
                    <div
                        class="col-span-full rounded-2xl border border-slate-200 bg-white px-5 py-8 text-center text-sm text-slate-500">
                        Belum ada cabang olahraga terdaftar.
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts::app>
