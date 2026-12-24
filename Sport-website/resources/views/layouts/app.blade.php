<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
    @livewireStyles

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body x-data="{ menuOpen: false }" @keydown.escape.window="menuOpen = false"
    class="flex min-h-screen flex-col bg-[#EFF6FD] text-slate-100 antialiased">
    <header class="sticky top-0 z-30 border-b border-white/10 bg-white backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-6">
            <a href="{{ route('home') }}" class="shrink-0 font-bold text-white">
                <img class="w-24 sm:w-32" src="{{ asset('images/logo-danantara-indonesia.webp') }}"
                    alt="Danantara Indonesia">
            </a>

            <nav class="hidden items-center gap-2 text-sm md:flex">
                <a href="{{ route('home') }}"
                    class="rounded-lg px-3 py-1.5 font-medium text-[#85909B] hover:bg-[#D9EAFF] hover:text-blue-700">Home</a>
                <a href="{{ route('matches.index') }}"
                    class="rounded-lg px-3 py-1.5 font-medium text-[#85909B] hover:bg-[#D9EAFF] hover:text-blue-700">Klasemen</a>
                <a href="{{ route('about') }}"
                    class="rounded-lg px-3 py-1.5 font-medium text-[#85909B] hover:bg-[#D9EAFF] hover:text-blue-700">About</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="shrink-0 font-bold text-white">
                    <img class="w-20 sm:w-24" src="{{ asset('images/logo-bri.png') }}" alt="Bank BRI">
                </a>
                <button type="button" @click="menuOpen = true" aria-label="Buka menu"
                    class="rounded-lg px-3 py-2 text-sm font-medium text-[#85909B] bg-[#D9EAFF] hover:text-blue-700">
                    &#9776;
                </button>
            </div>
        </div>
    </header>

    <div x-show="menuOpen" x-cloak class="fixed inset-0 z-50 flex justify-end">
        <div @click="menuOpen = false" class="fixed inset-0 bg-black/40"></div>
        <aside class="relative z-10 flex h-full w-72 flex-col bg-white p-5 text-slate-800 shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <span class="font-bold">Menu</span>
                <button type="button" @click="menuOpen = false" aria-label="Tutup menu"
                    class="rounded-lg px-2 py-1 text-slate-500 hover:bg-[#D9EAFF] hover:text-blue-700">
                    &times;
                </button>
            </div>
            <nav class="mt-4 flex flex-col gap-2 text-sm">
                <a href="{{ route('home') }}" @click="menuOpen = false"
                    class="rounded-lg px-3 py-2 font-medium text-[#85909B] hover:bg-[#D9EAFF] hover:text-blue-700">Home</a>
                <a href="{{ route('matches.index') }}" @click="menuOpen = false"
                    class="rounded-lg px-3 py-2 font-medium text-[#85909B] hover:bg-[#D9EAFF] hover:text-blue-700">Klasemen</a>
                <a href="{{ route('about') }}" @click="menuOpen = false"
                    class="rounded-lg px-3 py-2 font-medium text-[#85909B] hover:bg-[#D9EAFF] hover:text-blue-700">About</a>
                @auth
                    @if (auth()->user()->role === 'admin')
                        <div class="mt-3 border-t border-slate-200 pt-3">
                            <p class="px-3 pb-1 text-xs font-semibold uppercase tracking-wide text-slate-400">Panitia</p>
                        </div>
                        <a href="{{ route('admin.matches.index') }}" @click="menuOpen = false"
                            class="rounded-lg px-3 py-2 font-medium text-[#85909B] hover:bg-[#D9EAFF] hover:text-blue-700">Jadwal</a>
                        <a href="{{ route('admin.results.index') }}" @click="menuOpen = false"
                            class="rounded-lg px-3 py-2 font-medium text-[#85909B] hover:bg-[#D9EAFF] hover:text-blue-700">Hasil</a>
                        <a href="{{ route('admin.sports.index') }}" @click="menuOpen = false"
                            class="rounded-lg px-3 py-2 font-medium text-[#85909B] hover:bg-[#D9EAFF] hover:text-blue-700">Cabor</a>
                        <a href="{{ route('admin.regions.index') }}" @click="menuOpen = false"
                            class="rounded-lg px-3 py-2 font-medium text-[#85909B] hover:bg-[#D9EAFF] hover:text-blue-700">Kontingen</a>
                        <a href="{{ route('admin.comments.index') }}" @click="menuOpen = false"
                            class="rounded-lg px-3 py-2 font-medium text-[#85909B] hover:bg-[#D9EAFF] hover:text-blue-700">Komentar</a>
                    @endif
                @endauth
            </nav>
        </aside>
    </div>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="mt-16 w-full bg-blue-700 py-10 text-white">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-center gap-5 px-4">
            <div
                class="flex flex-wrap items-center justify-center gap-6 rounded-2xl bg-white px-7 py-4 shadow-sm sm:gap-8">
                <img src="{{ asset('images/logo-briliansportartcular.png') }}" alt="Brilian Sportacular"
                    class="h-11 w-auto object-contain sm:h-12">
                <img src="{{ asset('images/logo-brilian-wellbeing.png') }}" alt="Brilian Well-being"
                    class="h-11 w-auto object-contain sm:h-12">
                <img src="{{ asset('images/logo-brilian-comunity.png') }}" alt="Brilian Community"
                    class="h-11 w-auto object-contain sm:h-12">
            </div>

            <p class="text-center text-xs text-white/90 sm:text-sm">
                &copy; {{ date('Y') }} PT Bank Rakyat Indonesia (Persero) Tbk.
            </p>
        </div>
    </footer>

    @fluxScripts
    @livewireScripts
</body>

</html>
