@extends('layouts.shop')
@section('title', 'Sign in')

@section('content')
<div class="flex items-center justify-center px-5 py-16 min-h-[calc(100vh-72px)]">
    <div class="w-full max-w-md p-8 sm:p-10 glass rounded-3xl">
        <h1 class="text-3xl font-extrabold tracking-tight text-center">Welcome back</h1>
        <p class="mt-2 mb-8 text-sm text-center text-gray-400">Sign in to your iTrust Mobile account</p>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block mb-1.5 text-sm text-gray-300">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@email.com" class="field">
                @error('email') <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block mb-1.5 text-sm text-gray-300">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="••••••••" class="field">
                @error('password') <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 text-gray-400"><input type="checkbox" name="remember" class="rounded accent-white"> Remember me</label>
                <a href="{{ route('password.request') }}" class="text-gray-300 hover:text-white hover:underline">Forgot password?</a>
            </div>
            <button type="submit" class="w-full btn btn-light !py-3">Sign in</button>
        </form>
        <p class="mt-6 text-sm text-center text-gray-400">Don't have an account? <a href="{{ route('register') }}" class="text-white underline">Sign up</a></p>
    </div>
</div>
@endsection
