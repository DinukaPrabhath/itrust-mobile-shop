<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - iTrust Admin</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'] } } } }</script>
    <style>
        body { font-family: 'Inter', sans-serif; background:#0f1012; }
        .surface { background:#1a1c21; border:1px solid rgba(255,255,255,.06); }
        .btn { display:inline-flex; align-items:center; justify-content:center; gap:.4rem; font-weight:600; font-size:.875rem; border-radius:.6rem; padding:.5rem 1rem; transition:all .2s; cursor:pointer; }
        .btn-light { background:#fff; color:#111; } .btn-light:hover { background:#e5e7eb; }
        .btn-green { background:#16a34a; color:#fff; } .btn-green:hover { background:#22c55e; }
        .btn-ghost { border:1px solid rgba(255,255,255,.2); color:#e5e7eb; } .btn-ghost:hover { background:rgba(255,255,255,.1); }
        .btn-danger { background:rgba(220,38,38,.15); color:#f87171; border:1px solid rgba(220,38,38,.35); } .btn-danger:hover { background:#dc2626; color:#fff; }
        .field { width:100%; padding:.6rem .9rem; border-radius:.6rem; background:#12141a; border:1px solid #2d3038; color:#fff; font-size:.9rem; }
        .field:focus { outline:none; border-color:#9ca3af; box-shadow:0 0 0 3px rgba(156,163,175,.2); }
        .side-link { display:flex; white-space:nowrap; align-items:center; gap:.75rem; padding:.65rem .9rem; border-radius:.6rem; color:#9ca3af; font-weight:500; font-size:.9rem; transition:all .15s; }
        .side-link:hover { background:rgba(255,255,255,.06); color:#fff; }
        .side-link.active { background:#fff; color:#111; font-weight:600; }
        th { text-align:left; font-size:.7rem; letter-spacing:.06em; text-transform:uppercase; color:#9ca3af; font-weight:600; }
        @keyframes slidein { from { opacity:0; transform:translateY(-10px);} to { opacity:1; transform:none;} }
        .toast { animation: slidein .3s ease; }
    </style>
</head>
<body class="min-h-screen text-white antialiased lg:flex">
@php $active = fn ($p) => request()->is($p) ? 'active' : ''; @endphp

<aside class="lg:fixed lg:inset-y-0 lg:w-64 flex flex-wrap lg:flex-nowrap lg:flex-col gap-1.5 lg:gap-2 p-3 lg:p-4 border-b lg:border-b-0 lg:border-r border-white/5 bg-[#0b0c0e]">
    <div class="w-full px-2 pt-1 pb-2 lg:pt-2 lg:pb-6">
        <div class="text-lg font-extrabold">iTrust <span class="text-gray-400">Admin</span></div>
        <div class="hidden text-xs text-gray-500 lg:block">{{ auth()->user()->name }}</div>
    </div>
    <a href="{{ route('dashboard') }}" class="side-link {{ $active('dashboard') }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10-2a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1v-6z"/></svg>
        Dashboard
    </a>
    <a href="{{ route('phone.index') }}" class="side-link {{ $active('PhoneIndex') }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        Phones
    </a>
    <a href="{{ route('admin.orders') }}" class="side-link {{ $active('admin/orders') }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        Orders
    </a>
    <div class="hidden mt-auto space-y-1 lg:block">
        <a href="{{ route('home') }}" class="side-link">&larr; View shop</a>
        <a href="{{ route('profile.edit') }}" class="side-link">Profile</a>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button type="submit" class="w-full side-link">Log out</button>
        </form>
    </div>
    <a href="{{ route('home') }}" class="side-link lg:hidden">Shop</a>
    <form method="POST" action="{{ route('logout') }}" class="lg:hidden">@csrf
        <button class="side-link">Log out</button>
    </form>
</aside>

<div class="flex-1 min-w-0 lg:ml-64">
    @if(session('success') || session('error'))
        <div id="flash" class="fixed z-50 top-5 right-5 toast">
            <div class="px-5 py-3 text-sm font-semibold text-white rounded-xl shadow-2xl {{ session('error') ? 'bg-red-600' : 'bg-green-600' }}">{{ session('error') ?? session('success') }}</div>
        </div>
        <script>setTimeout(() => document.getElementById('flash')?.remove(), 4000);</script>
    @endif
    <main class="p-6 mx-auto lg:p-10 max-w-7xl">
        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
