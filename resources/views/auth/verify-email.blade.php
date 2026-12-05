@extends('layouts.shop')
@section('title', 'Verify email')

@section('content')
<div class="flex items-center justify-center px-5 py-16 min-h-[calc(100vh-72px)]">
    <div class="w-full max-w-md p-8 sm:p-10 glass rounded-3xl">
        <h1 class="text-3xl font-extrabold tracking-tight text-center">Verify your email</h1>
        <p class="mt-3 mb-6 text-sm text-center text-gray-400">Thanks for signing up! Please click the link we emailed you. Didn't get it? We'll gladly send another.</p>
        <div class="space-y-3">
            <form method="POST" action="{{ route('verification.send') }}">@csrf
                <button type="submit" class="w-full btn btn-light !py-3">Resend verification email</button>
            </form>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="w-full btn btn-ghost !py-3">Log out</button>
            </form>
        </div>
    </div>
</div>
@endsection
