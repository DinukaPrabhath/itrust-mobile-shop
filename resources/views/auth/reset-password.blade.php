@extends('layouts.shop')
@section('title', 'Reset password')

@section('content')
<div class="flex items-center justify-center px-5 py-16 min-h-[calc(100vh-72px)]">
    <div class="w-full max-w-md p-8 sm:p-10 glass rounded-3xl">
        <h1 class="mb-8 text-3xl font-extrabold tracking-tight text-center">Reset password</h1>
        <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <div>
                <label for="email" class="block mb-1.5 text-sm text-gray-300">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" class="field">
                @error('email') <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block mb-1.5 text-sm text-gray-300">New password</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="field">
                @error('password') <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block mb-1.5 text-sm text-gray-300">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="field">
                @error('password_confirmation') <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full btn btn-light !py-3">Reset password</button>
        </form>
    </div>
</div>
@endsection
