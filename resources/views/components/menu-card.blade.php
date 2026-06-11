@props(['menu'])

<article class="group overflow-hidden rounded-[2rem] bg-white shadow-xl shadow-[#5f3b1f]/10 ring-1 ring-black/5 transition duration-300 hover:-translate-y-1 hover:shadow-2xl">
    <div class="relative h-60 overflow-hidden">
        <img src="{{ $menu['image'] }}" alt="{{ $menu['name'] }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" width="640" height="427" loading="lazy" decoding="async" referrerpolicy="no-referrer">
        <span class="absolute left-4 top-4 rounded-full bg-[#1b120d]/90 px-4 py-2 text-xs font-bold uppercase tracking-wider text-[#f2cf95]">{{ $menu['category'] }}</span>
    </div>
    <div class="p-6">
        <div class="flex items-start justify-between gap-4">
            <h3 class="text-2xl font-black">{{ $menu['name'] }}</h3>
            <p class="shrink-0 rounded-full bg-[#f7f1e8] px-4 py-2 text-sm font-black text-[#7a4a24]">{{ $menu['price'] }}</p>
        </div>
        <p class="mt-4 leading-7 text-[#6f5b4b]">{{ $menu['description'] }}</p>
    </div>
</article>
