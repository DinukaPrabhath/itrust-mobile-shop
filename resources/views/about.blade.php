@extends('layouts.shop')
@section('title', 'About')

@section('content')
<div class="px-5 py-14 mx-auto max-w-5xl">
    <div class="text-center">
        <h1 class="text-4xl font-extrabold tracking-tight sm:text-6xl">About <span class="text-gray-400">iTrust Mobile</span></h1>
        <p class="max-w-2xl mx-auto mt-6 text-lg text-gray-300">We provide high-quality, genuine Apple devices to customers across Sri Lanka, with a focus on excellence, transparency and satisfaction.</p>
        <p class="max-w-2xl mx-auto mt-4 text-gray-400">Our team inspects, tests and certifies every phone so you only get the best &mdash; whether you want the latest model or a reliable used device.</p>
    </div>

    <div class="grid gap-6 mt-14 md:grid-cols-2">
        <div class="p-8 surface rounded-2xl">
            <h2 class="mb-3 text-xl font-bold">Our mission</h2>
            <p class="text-gray-400">To make premium Apple products accessible to everyone, building lasting relationships through trust and outstanding service.</p>
        </div>
        <div class="p-8 surface rounded-2xl">
            <h2 class="mb-3 text-xl font-bold">Why choose us?</h2>
            <ul class="space-y-2 text-gray-400">
                @foreach(['100% genuine Apple devices','Careful inspection and certification','Fair pricing and advance reservation','3-month warranty on every device','Friendly and responsive support'] as $point)
                    <li class="flex gap-2"><span class="text-green-400">✓</span>{{ $point }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    <h2 class="mt-16 mb-8 text-2xl font-bold text-center">Meet the team</h2>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([['Dinuka Prabhath','Founder & CEO'],['Vihas Sanchith','Manager'],['Visal Gunasekara','Technical Officer'],['Sihtum Nimhan','Manager']] as [$n, $r])
            <div class="p-6 text-center surface rounded-2xl lift">
                <div class="flex items-center justify-center mx-auto mb-4 text-xl font-bold rounded-full w-16 h-16 bg-white/10">{{ collect(explode(' ', $n))->map(fn ($p) => $p[0])->take(2)->implode('') }}</div>
                <div class="font-semibold">{{ $n }}</div>
                <div class="text-sm text-gray-400">{{ $r }}</div>
            </div>
        @endforeach
    </div>
</div>
@endsection
