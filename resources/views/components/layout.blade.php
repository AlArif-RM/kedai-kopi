@props(['active' => 'home'])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Arif Medan, cafe outdoor modern dengan ambience nyaman.">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <link rel="preconnect" href="https://images.unsplash.com">
    <link rel="preconnect" href="https://images.weserv.nl">
    <link rel="dns-prefetch" href="https://www.google.com">
    <title>{{ $title ?? 'Arif Medan' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f1e8] font-sans text-[#24170f] antialiased">
    <header class="fixed inset-x-0 top-0 z-50 border-b border-white/15 bg-[#1b120d]/90 text-white shadow-xl shadow-black/10 backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="text-lg font-black tracking-[0.22em]">ARIF</a>
            <div class="hidden items-center gap-8 text-sm font-semibold md:flex">
                <a href="{{ route('home') }}" class="{{ $active === 'home' ? 'text-[#d8a65c]' : 'hover:text-[#d8a65c]' }}">Home</a>
                <a href="{{ route('menu') }}" class="{{ $active === 'menu' ? 'text-[#d8a65c]' : 'hover:text-[#d8a65c]' }}">Menu</a>
                <a href="{{ route('galeri') }}" class="{{ $active === 'galeri' ? 'text-[#d8a65c]' : 'hover:text-[#d8a65c]' }}">Galeri</a>
                <a href="{{ route('home') }}#lokasi" class="hover:text-[#d8a65c]">Lokasi</a>
                <a href="{{ route('menu') }}" class="rounded-full bg-[#d8a65c] px-5 py-2 text-[#1b120d] hover:bg-white">Pesan di Kedai</a>
            </div>
            <button id="menu-toggle" class="grid h-10 w-10 place-items-center rounded-full border border-white/30 md:hidden" aria-label="Buka menu" aria-expanded="false">
                <span class="space-y-1.5">
                    <span class="block h-0.5 w-5 bg-white"></span>
                    <span class="block h-0.5 w-5 bg-white"></span>
                    <span class="block h-0.5 w-5 bg-white"></span>
                </span>
            </button>
        </nav>
        <div id="mobile-menu" class="hidden border-t border-white/10 bg-[#1b120d] px-4 pb-5 md:hidden">
            <div class="mx-auto grid max-w-7xl gap-3 pt-4 text-sm font-semibold">
                <a href="{{ route('home') }}" class="rounded-2xl px-4 py-3 hover:bg-white/10">Home</a>
                <a href="{{ route('menu') }}" class="rounded-2xl px-4 py-3 hover:bg-white/10">Menu</a>
                <a href="{{ route('galeri') }}" class="rounded-2xl px-4 py-3 hover:bg-white/10">Galeri</a>
                <a href="{{ route('home') }}#lokasi" class="rounded-2xl px-4 py-3 hover:bg-white/10">Lokasi</a>
                <a href="{{ route('menu') }}" class="rounded-2xl bg-[#d8a65c] px-4 py-3 text-[#1b120d]">Pesan di Kedai</a>
            </div>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="bg-[#1b120d] px-4 py-10 text-center text-sm text-white/70">
        <p class="flex flex-col items-center justify-center gap-3 sm:flex-row">Arif · Lapangan Merdeka · 08.00–18.00</p>
    </footer>
</body>
</html>
