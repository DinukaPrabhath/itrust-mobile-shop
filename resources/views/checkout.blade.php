@extends('layouts.shop')
@section('title', 'Checkout')

@section('content')
@php $advance = min(10000, $total); @endphp
<div class="px-5 py-12 mx-auto max-w-6xl">
    <h1 class="mb-8 text-4xl font-extrabold tracking-tight">Checkout</h1>

    <div class="grid gap-8 lg:grid-cols-5">
        {{-- Summary --}}
        <aside class="p-6 lg:col-span-2 h-fit surface rounded-2xl">
            <h2 class="mb-5 text-lg font-bold">Your order</h2>
            <ul class="space-y-3 text-sm">
                @foreach($cartItems as $item)
                    <li class="flex justify-between gap-4">
                        <span class="text-gray-300">{{ $item->phone->name }} &times; {{ $item->quantity }}</span>
                        <span class="font-semibold">LKR {{ number_format($item->phone->price * $item->quantity) }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-5 space-y-2 text-sm border-t border-white/10 pt-5">
                <div class="flex justify-between text-lg font-extrabold"><span>Total</span><span>LKR {{ number_format($total) }}</span></div>
                <div class="flex justify-between text-yellow-400"><span>Advance due now</span><span>LKR {{ number_format($advance) }}</span></div>
                <div class="flex justify-between text-gray-400"><span>Balance at store</span><span>LKR {{ number_format($total - $advance) }}</span></div>
            </div>
            <p class="mt-5 text-xs leading-relaxed text-gray-400">Pay the advance now to reserve your phone. Visit the store to inspect it and collect your bill. If you are not happy, you get your money back.</p>
        </aside>

        {{-- Form --}}
        <form action="{{ route('checkout.store') }}" method="POST" class="p-6 space-y-5 lg:col-span-3 surface rounded-2xl">
            @csrf
            <h2 class="text-lg font-bold">Billing details</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="block mb-1.5 text-sm text-gray-300">Full name</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="field">
                    @error('name') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block mb-1.5 text-sm text-gray-300">Email</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="field">
                    @error('email') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label class="block mb-1.5 text-sm text-gray-300">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="07X XXX XXXX" class="field">
                @error('phone') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block mb-1.5 text-sm text-gray-300">Address</label>
                <textarea name="address" rows="3" required class="field">{{ old('address') }}</textarea>
                @error('address') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>

            <hr class="border-white/10">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold">Payment</h2>
                <span class="text-xs text-gray-500">Demo only &mdash; card details are not stored</span>
            </div>
            <div>
                <label class="block mb-1.5 text-sm text-gray-300">Card number</label>
                <input type="text" inputmode="numeric" name="card_number" required placeholder="1234 5678 9012 3456" class="field">
            </div>
            <div>
                <label class="block mb-1.5 text-sm text-gray-300">Name on card</label>
                <input type="text" name="card_holder_name" required class="field">
            </div>
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block mb-1.5 text-sm text-gray-300">Expiry (MM/YY)</label>
                    <input type="text" name="expiry" required maxlength="5" placeholder="MM/YY" class="field">
                </div>
                <div>
                    <label class="block mb-1.5 text-sm text-gray-300">CVC</label>
                    <input type="text" inputmode="numeric" name="cvc" required maxlength="4" placeholder="123" class="field">
                </div>
            </div>
            <button type="submit" class="w-full btn btn-green !py-3.5 text-base">Place order &middot; Pay LKR {{ number_format($advance) }}</button>
        </form>
    </div>
</div>
@endsection
