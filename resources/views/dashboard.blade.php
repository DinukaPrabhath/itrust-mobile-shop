@extends('layouts.shop')
@section('title', 'My Account')

@section('content')
<div class="px-5 py-14 mx-auto max-w-5xl">
    <h1 class="text-4xl font-extrabold tracking-tight">Welcome, {{ Auth::user()->name }}</h1>
    <p class="mt-2 text-gray-400">Manage your orders and account.</p>

    <div class="grid gap-6 mt-10 sm:grid-cols-2 lg:grid-cols-3">
        @foreach([
            ['📦', 'Your orders', 'Track the status of current and past orders.', route('orders.index'), 'View orders'],
            ['🛒', 'Your cart', 'Review the phones you have picked.', route('cart.index'), 'Open cart'],
            ['👤', 'Profile', 'Update your details and password.', route('profile.edit'), 'Edit profile'],
        ] as [$icon, $title, $text, $href, $cta])
            <div class="flex flex-col p-6 surface rounded-2xl lift">
                <div class="text-3xl">{{ $icon }}</div>
                <h2 class="mt-4 text-lg font-bold">{{ $title }}</h2>
                <p class="flex-1 mt-1 mb-5 text-sm text-gray-400">{{ $text }}</p>
                <a href="{{ $href }}" class="btn btn-light !py-2 text-sm">{{ $cta }}</a>
            </div>
        @endforeach
    </div>
</div>
@endsection
