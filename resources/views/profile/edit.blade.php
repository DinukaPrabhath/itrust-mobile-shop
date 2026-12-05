@extends('layouts.shop')
@section('title', 'Profile')

@section('content')
<div class="px-5 py-12 mx-auto max-w-3xl">
    <h1 class="text-4xl font-extrabold tracking-tight">Profile</h1>
    <p class="mt-1 mb-8 text-gray-400">Manage your details, password and account.</p>

    <div class="space-y-6">
        <div class="p-7 surface rounded-2xl">@include('profile.partials.update-profile-information-form')</div>
        <div class="p-7 surface rounded-2xl">@include('profile.partials.update-password-form')</div>
        <div class="p-7 surface rounded-2xl border-red-500/20">@include('profile.partials.delete-user-form')</div>
    </div>
</div>
@endsection
