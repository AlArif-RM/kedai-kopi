<x-layout title="Arif Medan" active="home">
    <section class="relative min-h-screen overflow-hidden bg-[#1b120d] pt-24 text-white">
        <img src="https://images.unsplash.com/photo-1507914372368-b2b085b925a1?auto=format&fit=crop&w=1400&q=75" alt="Cafe ambience Arif" class="absolute inset-0 h-full w-full object-cover opacity-45" width="1400" height="933" fetchpriority="high" decoding="async" referrerpolicy="no-referrer">
        <div class="absolute inset-0 bg-gradient-to-b from-[#1b120d]/80 via-[#1b120d]/45 to-[#f7f1e8]"></div>
        <div class="relative mx-auto grid min-h-[calc(100vh-6rem)] max-w-7xl place-items-center px-4 py-20 sm:px-6 lg:px-8">
            <div class="max-w-3xl text-center">
                <p class="mb-5 inline-flex rounded-full border border-white/25 bg-white/10 px-5 py-2 text-xs font-bold uppercase tracking-[0.28em] text-[#f2cf95] backdrop-blur">Outdoor Cafe · Medan</p>
                <h1 class="text-5xl font-black leading-tight sm:text-6xl lg:text-7xl">Arif</h1>
                <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-white/85">Tempat singgah elegan dengan kopi, udara terbuka, dan ambience santai untuk menikmati hari di Medan.</p>
                <div class="mt-9 flex flex-col justify-center gap-4 sm:flex-row">
                    <a href="{{ route('menu') }}" class="rounded-full bg-[#d8a65c] px-8 py-4 font-bold text-[#1b120d] shadow-xl shadow-black/20 hover:bg-white">Lihat Semua Menu</a>
                    <a href="#lokasi" class="rounded-full border border-white/40 px-8 py-4 font-bold text-white hover:bg-white hover:text-[#1b120d]">Lihat Lokasi</a>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-20 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="font-bold uppercase tracking-[0.25em] text-[#9b6634]">Favorit Kami</p>
                    <h2 class="mt-3 text-4xl font-black">Preview Menu</h2>
                </div>
                <a href="{{ route('menu') }}" class="font-bold text-[#7a4a24] hover:text-[#1b120d]">Lihat Semua Menu</a>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($menus as $menu)
                    <x-menu-card :menu="$menu" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-[#24170f] px-4 py-20 text-white sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="font-bold uppercase tracking-[0.25em] text-[#d8a65c]">Ambience</p>
                    <h2 class="mt-3 text-4xl font-black">Galeri Arif</h2>
                </div>
                <a href="{{ route('galeri') }}" class="font-bold text-[#d8a65c] hover:text-white">Lihat Galeri</a>
            </div>
            <div class="grid grid-cols-2 gap-3 md:grid-cols-4 md:gap-5">
                @foreach ($gallery as $image)
                    <img src="{{ $image }}" alt="Galeri Arif" class="h-44 w-full rounded-3xl object-cover shadow-xl md:h-64" width="640" height="427" loading="lazy" decoding="async" referrerpolicy="no-referrer">
                @endforeach
            </div>
        </div>
    </section>

    <section id="lokasi" class="px-4 py-20 sm:px-6 lg:px-8">
        <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-[0.8fr_1.2fr]">
            <div class="rounded-[2rem] bg-white p-8 shadow-xl shadow-[#5f3b1f]/10">
                <p class="font-bold uppercase tracking-[0.25em] text-[#9b6634]">Lokasi</p>
                <h2 class="mt-3 text-4xl font-black">Datang ke Arif</h2>
                <p class="mt-5 leading-8 text-[#6f5b4b]">Lapangan Merdeka</p>
                <p class="mt-6 text-xl font-black text-[#1b120d]">Buka setiap hari 08.00–18.00</p>
                <a href="{{ route('menu') }}" class="mt-8 inline-flex rounded-full bg-[#1b120d] px-7 py-4 font-bold text-white hover:bg-[#d8a65c] hover:text-[#1b120d]">Lihat Menu</a>
            </div>
            <iframe title="Lokasi Arif" src="https://www.google.com/maps?q=Lapangan%20Merdeka&output=embed" class="min-h-[420px] w-full rounded-[2rem] border-0 shadow-xl shadow-[#5f3b1f]/10" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>
</x-layout>
