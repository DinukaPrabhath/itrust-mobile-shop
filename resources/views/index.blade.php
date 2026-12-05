@extends('layouts.shop')
@section('title', 'Home')

@section('content')
{{-- Hero --}}
<section class="relative flex items-center justify-center min-h-[640px] h-[88vh] overflow-hidden">
    <video autoplay loop muted playsinline class="absolute inset-0 object-cover w-full h-full opacity-60">
        <source src="{{ asset('videos/phone.mp4') }}" type="video/mp4">
    </video>
    <div class="absolute inset-0 bg-gradient-to-t from-[#0f1012] via-[#0f1012]/60 to-[#0f1012]/30"></div>
    <div class="relative z-10 max-w-3xl px-6 text-center">
        <span class="inline-block px-4 py-1.5 mb-6 text-xs font-semibold tracking-widest text-gray-300 uppercase border rounded-full border-white/15 bg-white/5">Certified pre-owned Apple</span>
        <h1 class="text-5xl font-extrabold leading-tight tracking-tight sm:text-7xl">
            Premium iPhones.<br><span class="text-gray-400">Honest prices.</span>
        </h1>
        <p class="max-w-xl mx-auto mt-6 text-lg text-gray-300">Buy second-hand iPhones with confidence. Every device is inspected, tested and warrantied.</p>
        <div class="flex flex-col justify-center gap-4 mt-10 sm:flex-row">
            <a href="{{ route('product') }}" class="btn btn-light !px-8 !py-3.5 text-base">Browse Products</a>
            <a href="{{ route('about') }}" class="btn btn-ghost !px-8 !py-3.5 text-base">Why iTrust?</a>
        </div>
    </div>
</section>

{{-- Featured --}}
@if($featured->count())
<section class="px-5 py-20 mx-auto max-w-7xl">
    <div class="flex items-end justify-between mb-10">
        <div>
            <h2 class="text-3xl font-extrabold sm:text-4xl">Latest arrivals</h2>
            <p class="mt-2 text-gray-400">Fresh stock, ready to reserve.</p>
        </div>
        <a href="{{ route('product') }}" class="hidden text-sm font-semibold text-gray-300 hover:text-white sm:block">View all &rarr;</a>
    </div>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($featured as $phone)
            @include('partials.phone-card', ['phone' => $phone])
        @endforeach
    </div>
</section>
@endif

{{-- Why us --}}
<section class="px-5 py-16 mx-auto max-w-7xl">
    <h2 class="mb-12 text-3xl font-extrabold text-center sm:text-4xl">Why choose us?</h2>
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        @foreach([
            ['Quality checked', 'Every phone passes a full multi-point inspection before listing.', 'M5 13l4 4L19 7'],
            ['Secure reservation', 'Reserve with a small advance. Inspect in store before you pay the rest.', 'M12 11c0-1.1.9-2 2-2s2 .9 2 2v1H8v-1c0-1.1.9-2 2-2m-4 3h12v6H6v-6z'],
            ['3-month warranty', 'Peace of mind on every device we sell.', 'M9 12l2 2 4-4m5.6-1.9A11.9 11.9 0 0112 3a11.9 11.9 0 01-8.6 3.1A12 12 0 0012 21a12 12 0 008.6-12.9z'],
            ['Real support', 'Friendly, knowledgeable help whenever you need it.', 'M18 10c0 3.3-2.7 6-6 6l-4 4v-4a6 6 0 1110-6z'],
        ] as [$t, $d, $icon])
            <div class="p-7 surface rounded-2xl lift">
                <div class="flex items-center justify-center mb-5 w-11 h-11 rounded-xl bg-white/10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                </div>
                <h3 class="text-lg font-bold">{{ $t }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-gray-400">{{ $d }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Coming soon --}}
<section class="px-5 py-16 mx-auto max-w-7xl">
    <h2 class="mb-2 text-3xl font-extrabold sm:text-4xl">Coming soon</h2>
    <p class="mb-10 text-gray-400">A peek at what's landing next.</p>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach(['h1.png', 'h2.png', 'h3.png', 'h4.jpg'] as $img)
            <img src="{{ asset('images/' . $img) }}" alt="Coming soon" loading="lazy" class="object-cover w-full h-96 rounded-2xl border border-white/10 lift">
        @endforeach
    </div>
</section>
@endsection
