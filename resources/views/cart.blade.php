@extends('layouts.shop')
@section('title', 'Your Cart')

@section('content')
<div class="px-5 py-12 mx-auto max-w-5xl">
    <h1 class="mb-8 text-4xl font-extrabold tracking-tight">Your Cart</h1>

    @if($cartItems->count() > 0)
        @php $total = $cartItems->sum(fn ($i) => $i->phone->price * $i->quantity); @endphp
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="space-y-4 lg:col-span-2">
                @foreach($cartItems as $item)
                    <div class="flex flex-wrap items-center gap-4 p-4 sm:flex-nowrap sm:gap-5 surface rounded-2xl">
                        <img src="{{ asset('storage/' . $item->phone->image) }}" alt="{{ $item->phone->name }}" class="object-contain w-24 h-24 p-2 rounded-xl bg-white/5">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold break-words">{{ $item->phone->name }}</h3>
                            <p class="text-sm text-gray-400">{{ strtoupper($item->phone->storage) }} &middot; <span class="capitalize">{{ $item->phone->color }}</span></p>
                            <p class="mt-1 text-sm text-gray-400">Qty {{ $item->quantity }}</p>
                        </div>
                        <div class="flex items-center justify-between w-full pt-3 border-t sm:block sm:w-auto sm:pt-0 sm:border-0 sm:text-right border-white/10">
                            <div class="font-extrabold">LKR {{ number_format($item->phone->price * $item->quantity) }}</div>
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="sm:mt-2">
                                @csrf @method('DELETE')
                                <button class="text-sm text-red-400 hover:text-red-300">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="p-6 h-fit surface rounded-2xl">
                <h2 class="mb-5 text-lg font-bold">Order summary</h2>
                <div class="flex justify-between text-sm text-gray-300"><span>Subtotal</span><span>LKR {{ number_format($total) }}</span></div>
                <div class="flex justify-between pt-4 mt-4 text-lg font-extrabold border-t border-white/10"><span>Total</span><span>LKR {{ number_format($total) }}</span></div>
                <div class="p-4 mt-5 text-sm text-yellow-200 border rounded-xl bg-yellow-500/10 border-yellow-500/20">
                    Pay a <strong>LKR 10,000</strong> advance to reserve. Inspect the phone in store &mdash; not happy? Full refund.
                </div>
                <a href="{{ route('checkout.index') }}" class="w-full mt-5 btn btn-green">Proceed to checkout</a>
                <a href="{{ route('product') }}" class="block mt-3 text-sm text-center text-gray-400 hover:text-white">Continue shopping</a>
            </aside>
        </div>
    @else
        <div class="py-24 text-center surface rounded-2xl">
            <div class="text-5xl">🛒</div>
            <p class="mt-4 text-xl font-semibold">Your cart is empty</p>
            <p class="mt-1 text-gray-400">Find something you love.</p>
            <a href="{{ route('product') }}" class="mt-6 btn btn-light">Browse products</a>
        </div>
    @endif
</div>
@endsection
