<x-layout title="Menu Arif" active="menu">
    <section class="bg-[#1b120d] px-4 pb-16 pt-32 text-white sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl text-center">
            <p class="font-bold uppercase tracking-[0.25em] text-[#d8a65c]">Our Menu</p>
            <h1 class="mt-4 text-5xl font-black">Menu Lengkap</h1>
            <p class="mx-auto mt-5 max-w-2xl text-white/75">Pilihan coffee dan non coffee untuk menemani suasana santai di Arif.</p>
        </div>
    </section>

    <section class="px-4 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="mb-10 flex flex-wrap justify-center gap-3" id="menu-filter">
                @foreach (['Semua', 'Coffee', 'Non Coffee'] as $category)
                    <button class="filter-btn rounded-full border border-[#d8a65c] px-6 py-3 text-sm font-black text-[#7a4a24] transition hover:bg-[#1b120d] hover:text-white data-[active=true]:bg-[#1b120d] data-[active=true]:text-white" data-category="{{ $category }}" data-active="{{ $category === 'Semua' ? 'true' : 'false' }}">{{ $category }}</button>
                @endforeach
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($menus as $menu)
                    <div class="menu-item" data-category="{{ $menu['category'] }}">
                        <x-menu-card :menu="$menu" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layout>
