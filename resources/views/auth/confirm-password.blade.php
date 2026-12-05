@extends('layouts.shop')
@section('title', 'Confirm password')

@section('content')
<div class="flex items-center justify-center px-5 py-16 min-h-[calc(100vh-72px)]">
    <div class="w-full max-w-md p-8 sm:p-10 glass rounded-3xl">
        <h1 class="text-3xl font-extrabold tracking-tight text-center">Confirm password</h1>
        <p class="mt-2 mb-8 text-sm text-center text-gray-400">This is a secure area. Please confirm your password to continue.</p>
        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
            @csrf
            <div>
                <label for="password" class="block mb-1.5 text-sm text-gray-300">Password</label>
                <input id="password" name="password" type="password" required autofocus autocomplete="current-password" class="field">
                @error('password') <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full btn btn-light !py-3">Confirm</button>
        </form>
    </div>
</div>
@endsection
