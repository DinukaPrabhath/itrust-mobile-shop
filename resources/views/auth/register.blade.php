@extends('layouts.shop')
@section('title', 'Create account')

@section('content')
<div class="flex items-center justify-center px-5 py-16 min-h-[calc(100vh-72px)]">
    <div class="w-full max-w-md p-8 sm:p-10 glass rounded-3xl">
        <h1 class="text-3xl font-extrabold tracking-tight text-center">Create your account</h1>
        <p class="mt-2 mb-8 text-sm text-center text-gray-400">Join iTrust Mobile in a few seconds</p>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf
            <div>
                <label for="name" class="block mb-1.5 text-sm text-gray-300">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Your name" class="field">
                @error('name') <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block mb-1.5 text-sm text-gray-300">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@email.com" class="field">
                @error('email') <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block mb-1.5 text-sm text-gray-300">Password</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="At least 8 characters" class="field">
                @error('password') <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block mb-1.5 text-sm text-gray-300">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="••••••••" class="field">
            </div>
            <button type="submit" class="w-full btn btn-light !py-3">Create account</button>
        </form>
        <p class="mt-6 text-sm text-center text-gray-400">Already registered? <a href="{{ route('login') }}" class="text-white underline">Sign in</a></p>
    </div>
</div>
@endsection
