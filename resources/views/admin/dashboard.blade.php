@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h1 class="text-3xl font-extrabold tracking-tight">Welcome back, {{ Auth::user()->name }}</h1>
<p class="mt-1 text-gray-400">Here's what's happening in your shop.</p>

<div class="grid gap-5 mt-8 sm:grid-cols-2 xl:grid-cols-4">
    @foreach([
        ['Revenue (completed)', 'LKR '.number_format($stats['revenue']), 'text-green-400'],
        ['Orders', $stats['orders'], 'text-white'],
        ['Pending approval', $stats['pending'], $stats['pending'] ? 'text-yellow-400' : 'text-white'],
        ['Phones listed', $stats['phones'], 'text-white'],
    ] as [$label, $value, $color])
        <div class="p-6 surface rounded-2xl">
            <div class="text-sm text-gray-400">{{ $label }}</div>
            <div class="mt-2 text-3xl font-extrabold {{ $color }}">{{ $value }}</div>
        </div>
    @endforeach
</div>

<div class="grid gap-6 mt-8 lg:grid-cols-3">
    <section class="overflow-hidden surface rounded-2xl lg:col-span-2">
        <div class="flex items-center justify-between p-6 pb-4">
            <h2 class="text-lg font-bold">Recent orders</h2>
            <a href="{{ route('admin.orders') }}" class="text-sm text-gray-400 hover:text-white">View all &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-y border-white/5"><th class="px-6 py-3">Order</th><th class="px-6 py-3">Customer</th><th class="px-6 py-3">Total</th><th class="px-6 py-3">Status</th></tr></thead>
                <tbody>
                @forelse($recent as $o)
                    <tr class="border-b border-white/5 last:border-0">
                        <td class="px-6 py-3 font-semibold">#{{ $o->id }}</td>
                        <td class="px-6 py-3 text-gray-300">{{ $o->user->name ?? $o->name }}</td>
                        <td class="px-6 py-3">LKR {{ number_format($o->total) }}</td>
                        <td class="px-6 py-3">@include('admin.partials.status', ['status' => $o->status])</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-10 text-center text-gray-500">No orders yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="p-6 surface rounded-2xl">
        <h2 class="mb-4 text-lg font-bold">Quick actions</h2>
        <div class="space-y-3">
            <a href="{{ route('phone.index') }}" class="w-full btn btn-light">Manage phones</a>
            <a href="{{ route('admin.orders') }}" class="w-full btn btn-ghost">Manage orders</a>
            <a href="{{ route('home') }}" class="w-full btn btn-ghost">View shop</a>
        </div>
        <div class="pt-5 mt-6 text-sm text-gray-400 border-t border-white/5">{{ $stats['customers'] }} registered customer{{ $stats['customers'] == 1 ? '' : 's' }}</div>
    </section>
</div>
@endsection
