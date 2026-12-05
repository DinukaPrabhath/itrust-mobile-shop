@extends('layouts.shop')
@section('title', 'My Orders')

@section('content')
<div class="px-5 py-12 mx-auto max-w-4xl">
    <h1 class="mb-8 text-4xl font-extrabold tracking-tight">My Orders</h1>

    @forelse($orders as $order)
        @php
            $badge = match($order->status) {
                'completed' => 'bg-green-500/15 text-green-400 border-green-500/30',
                'pending'   => 'bg-yellow-500/15 text-yellow-400 border-yellow-500/30',
                default     => 'bg-gray-500/15 text-gray-300 border-gray-500/30',
            };
        @endphp
        <div class="p-6 mb-5 surface rounded-2xl">
            <div class="flex flex-wrap items-start justify-between gap-3 pb-4 mb-4 border-b border-white/10">
                <div>
                    <div class="text-lg font-bold">Order #{{ $order->id }}</div>
                    <div class="text-sm text-gray-400">{{ $order->created_at->format('d M Y, H:i') }}</div>
                    @if($order->verification_code)
                        <div class="mt-1 text-sm text-gray-400">Verification code: <span class="font-mono font-semibold text-white">{{ $order->verification_code }}</span></div>
                    @endif
                </div>
                <span class="px-3 py-1 text-xs font-semibold border rounded-full {{ $badge }}">{{ ucfirst($order->status) }}</span>
            </div>
            <ul class="space-y-2 text-sm">
                @foreach($order->items as $item)
                    <li class="flex justify-between">
                        <span class="text-gray-300">{{ $item->phone->name ?? 'Removed product' }} &times; {{ $item->quantity }}</span>
                        <span>LKR {{ number_format($item->price * $item->quantity) }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="flex justify-between pt-4 mt-4 font-extrabold border-t border-white/10"><span>Total</span><span>LKR {{ number_format($order->total) }}</span></div>
        </div>
    @empty
        <div class="py-24 text-center surface rounded-2xl">
            <div class="text-5xl">📦</div>
            <p class="mt-4 text-xl font-semibold">No orders yet</p>
            <a href="{{ route('product') }}" class="mt-6 btn btn-light">Start shopping</a>
        </div>
    @endforelse
</div>
@endsection
