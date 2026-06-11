<x-layout title="Galeri Arif" active="galeri">
    <section class="bg-[#1b120d] px-4 pb-16 pt-32 text-white sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl text-center">
            <p class="font-bold uppercase tracking-[0.25em] text-[#d8a65c]">Gallery</p>
            <h1 class="mt-4 text-5xl font-black">Galeri Ambience</h1>
            <p class="mx-auto mt-5 max-w-2xl text-white/75">Visual outdoor, rice field mood, dan sudut cafe yang nyaman untuk bersantai.</p>
        </div>
    </section>

    <section class="px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto columns-1 gap-5 space-y-5 sm:columns-2 lg:columns-3 xl:columns-4">
            @foreach ($gallery as $index => $image)
                <img src="{{ $image }}" alt="Galeri Arif {{ $index + 1 }}" class="w-full break-inside-avoid rounded-[2rem] object-cover shadow-xl shadow-[#5f3b1f]/10 {{ $index % 3 === 0 ? 'h-80' : 'h-64' }}" width="640" height="427" loading="lazy" decoding="async" referrerpolicy="no-referrer">
            @endforeach
        </div>
    </section>
</x-layout>
