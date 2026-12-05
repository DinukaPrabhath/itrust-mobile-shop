@extends('layouts.shop')
@section('title', 'Forgot password')

@section('content')
<div class="flex items-center justify-center px-5 py-16 min-h-[calc(100vh-72px)]">
    <div class="w-full max-w-md p-8 sm:p-10 glass rounded-3xl">
        <h1 class="text-3xl font-extrabold tracking-tight text-center">Forgot password?</h1>
        <p class="mt-2 mb-8 text-sm text-center text-gray-400">Enter your email and we'll send you a reset link.</p>
        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block mb-1.5 text-sm text-gray-300">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="you@email.com" class="field">
                @error('email') <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full btn btn-light !py-3">Email reset link</button>
        </form>
        <p class="mt-6 text-sm text-center text-gray-400"><a href="{{ route('login') }}" class="text-white underline">Back to sign in</a></p>
    </div>
</div>
@endsection
