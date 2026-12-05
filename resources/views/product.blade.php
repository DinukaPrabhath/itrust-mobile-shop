@extends('layouts.shop')
@section('title', 'Products')

@section('content')
<section class="relative flex items-center justify-center h-[420px] overflow-hidden">
    <video autoplay loop muted playsinline class="absolute inset-0 object-cover w-full h-full opacity-50">
        <source src="{{ asset('videos/14intro2.mp4') }}" type="video/mp4">
    </video>
    <div class="absolute inset-0 bg-gradient-to-t from-[#0f1012] to-[#0f1012]/40"></div>
    <div class="relative z-10 px-6 text-center">
        <h1 class="text-4xl font-extrabold tracking-tight sm:text-6xl">Our Premium Selection</h1>
        <p class="max-w-2xl mx-auto mt-4 text-lg text-gray-300">Certified pre-owned Apple devices, each tested to premium standards.</p>
    </div>
</section>

<section class="px-5 py-14 mx-auto max-w-7xl">
    <div class="flex flex-col gap-4 mb-10 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-2xl font-bold">iPhones <span class="ml-1 text-base font-medium text-gray-500">({{ $phones->count() }})</span></h2>
        <input id="search" type="search" placeholder="Search by name, colour or storage..." class="field sm:max-w-xs">
    </div>

    @if($phones->isEmpty())
        <p class="py-20 text-center text-gray-400">No products available right now. Please check back soon.</p>
    @else
        <div id="grid" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach($phones as $phone)
                <div data-search="{{ strtolower($phone->name . ' ' . $phone->color . ' ' . $phone->storage) }}">
                    @include('partials.phone-card', ['phone' => $phone])
                </div>
            @endforeach
        </div>
        <p id="empty" class="hidden py-20 text-center text-gray-400">No phones match your search.</p>
    @endif
</section>
@endsection

@push('scripts')
<script>
    const s = document.getElementById('search');
    s?.addEventListener('input', () => {
        const q = s.value.trim().toLowerCase();
        let shown = 0;
        document.querySelectorAll('#grid > [data-search]').forEach(el => {
            const hit = el.dataset.search.includes(q);
            el.style.display = hit ? '' : 'none';
            if (hit) shown++;
        });
        document.getElementById('empty').classList.toggle('hidden', shown > 0);
    });
</script>
@endpush
