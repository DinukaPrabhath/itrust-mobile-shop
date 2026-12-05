@extends('layouts.shop')
@section('title', 'Contact')

@section('content')
<div class="px-5 py-14 mx-auto max-w-6xl">
    <div class="mb-12 text-center">
        <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl">Contact <span class="text-gray-400">us</span></h1>
        <p class="mt-3 text-gray-400">Questions about a phone or an order? We'd love to help.</p>
    </div>

    <div class="grid gap-8 lg:grid-cols-2">
        <form method="POST" action="{{ route('contact.send') }}" class="p-8 space-y-5 surface rounded-2xl">
            @csrf
            <div>
                <label for="name" class="block mb-1.5 text-sm text-gray-300">Name</label>
                <input id="name" name="name" type="text" required value="{{ old('name') }}" placeholder="Your name" class="field">
                @error('name') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block mb-1.5 text-sm text-gray-300">Email</label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}" placeholder="you@email.com" class="field">
                @error('email') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="message" class="block mb-1.5 text-sm text-gray-300">Message</label>
                <textarea id="message" name="message" rows="5" required placeholder="How can we help?" class="field">{{ old('message') }}</textarea>
                @error('message') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full btn btn-light !py-3">Send message</button>
            <p class="text-sm text-center text-gray-400">Or email <a href="mailto:info@itrust.lk" class="text-gray-200 underline hover:text-white">info@itrust.lk</a></p>
        </form>

        <div class="overflow-hidden surface rounded-2xl min-h-[420px]">
            <iframe class="w-full h-full min-h-[420px]" style="border:0" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"
                src="https://www.google.com/maps?q=Colombo+03,+Sri+Lanka&output=embed"></iframe>
        </div>
    </div>
</div>
@endsection
