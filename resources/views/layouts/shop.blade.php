<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'iTrust Mobile') - iTrust Mobile</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #0f1012; }
        .glass { background: rgba(28,30,35,.72); backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,.07); box-shadow: 0 10px 40px rgba(0,0,0,.35); }
        .surface { background: #1a1c21; border: 1px solid rgba(255,255,255,.06); }
        .btn { display:inline-flex; align-items:center; justify-content:center; gap:.5rem; font-weight:600; border-radius:.75rem; padding:.65rem 1.25rem; transition:all .2s ease; }
        .btn-light { background:#fff; color:#111; }
        .btn-light:hover { background:#e5e7eb; transform:translateY(-1px); }
        .btn-ghost { border:1px solid rgba(255,255,255,.25); color:#fff; }
        .btn-ghost:hover { background:#fff; color:#111; }
        .btn-green { background:#16a34a; color:#fff; }
        .btn-green:hover { background:#22c55e; }
        .btn-danger { background:rgba(220,38,38,.15); color:#f87171; border:1px solid rgba(220,38,38,.35); }
        .btn-danger:hover { background:#dc2626; color:#fff; }
        .field { width:100%; padding:.7rem 1rem; border-radius:.75rem; background:#12141a; border:1px solid #2d3038; color:#fff; transition:border-color .2s, box-shadow .2s; }
        .field:focus { outline:none; border-color:#9ca3af; box-shadow:0 0 0 3px rgba(156,163,175,.2); }
        .lift { transition: transform .25s ease, box-shadow .25s ease; }
        .lift:hover { transform: translateY(-4px); box-shadow: 0 18px 40px rgba(0,0,0,.45); }
        .nav-link { position:relative; color:#d1d5db; transition:color .2s; }
        .nav-link:hover, .nav-link.active { color:#fff; }
        .nav-link.active::after { content:''; position:absolute; left:0; right:0; bottom:-6px; height:2px; background:#fff; border-radius:2px; }
        html, body { overflow-x: hidden; }
        @keyframes slidein { from { opacity:0; transform: translateY(-10px);} to { opacity:1; transform:none;} }
        .toast { animation: slidein .3s ease; }
    </style>
    @stack('head')
</head>
<body class="min-h-screen text-white antialiased flex flex-col">
@php
    $cartCount = auth()->check() ? \App\Models\Cart::where('user_id', auth()->id())->count() : 0;
    $isActive = fn ($pattern) => request()->is($pattern) ? 'active' : '';
@endphp

<header class="fixed top-0 left-0 z-40 w-full border-b border-white/5 bg-[#0f1012]/80 backdrop-blur-xl">
    <nav class="flex items-center justify-between px-5 py-3.5 mx-auto max-w-7xl">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <img src="{{ asset('images/logo1.png') }}" alt="" class="object-contain w-9 h-9 rounded-lg" onerror="this.style.display='none'">
            <span class="text-lg font-extrabold tracking-tight">iTrust <span class="text-gray-400">Mobile</span></span>
        </a>

        <ul class="items-center hidden gap-8 text-sm font-semibold md:flex">
            <li><a href="{{ route('home') }}" class="nav-link {{ $isActive('/') }}">Home</a></li>
            <li><a href="{{ route('product') }}" class="nav-link {{ $isActive('product') }}">Products</a></li>
            <li><a href="{{ route('about') }}" class="nav-link {{ $isActive('about') }}">About</a></li>
            <li><a href="{{ route('contact') }}" class="nav-link {{ $isActive('contact') }}">Contact</a></li>
        </ul>

        <div class="flex items-center gap-3 text-sm font-semibold">
            <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-300 transition hover:text-white" aria-label="Cart">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l3-8H5.4M7 13L5.4 5M7 13l-2.3 4.3A1 1 0 005.6 19H19M9 22a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/></svg>
                @if($cartCount > 0)
                    <span class="absolute top-0 right-0 flex items-center justify-center w-5 h-5 text-[11px] font-bold text-black bg-white rounded-full">{{ $cartCount }}</span>
                @endif
            </a>
            <div class="items-center hidden gap-3 md:flex">
            @auth
                <a href="{{ route('dashboard') }}" class="px-3 py-2 text-gray-300 transition hover:text-white">
                    {{ auth()->user()->user_type === 'admin' ? 'Admin' : 'My Account' }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost !py-2 !px-4">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-3 py-2 text-gray-300 transition hover:text-white">Login</a>
                <a href="{{ route('register') }}" class="btn btn-light !py-2 !px-4">Sign up</a>
            @endauth
            </div>
            <button id="menu-btn" type="button" class="p-2 text-gray-300 md:hidden hover:text-white" aria-label="Menu" aria-expanded="false">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </nav>
    <div id="mobile-menu" class="hidden px-5 pb-5 border-t md:hidden border-white/5 bg-[#0f1012]">
        <ul class="py-3 text-base font-semibold divide-y divide-white/5">
            <li><a class="block py-3 {{ $isActive('/') ? 'text-white' : 'text-gray-300' }}" href="{{ route('home') }}">Home</a></li>
            <li><a class="block py-3 {{ $isActive('product') ? 'text-white' : 'text-gray-300' }}" href="{{ route('product') }}">Products</a></li>
            <li><a class="block py-3 {{ $isActive('about') ? 'text-white' : 'text-gray-300' }}" href="{{ route('about') }}">About</a></li>
            <li><a class="block py-3 {{ $isActive('contact') ? 'text-white' : 'text-gray-300' }}" href="{{ route('contact') }}">Contact</a></li>
            @auth
                <li><a class="block py-3 text-gray-300" href="{{ route('dashboard') }}">{{ auth()->user()->user_type === 'admin' ? 'Admin' : 'My Account' }}</a></li>
            @endauth
        </ul>
        @auth
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="w-full btn btn-ghost">Logout</button>
            </form>
        @else
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('login') }}" class="btn btn-ghost">Login</a>
                <a href="{{ route('register') }}" class="btn btn-light">Sign up</a>
            </div>
        @endauth
    </div>
</header>

{{-- Flash messages --}}
@php
    $statusMap = ['profile-updated' => 'Profile updated.', 'password-updated' => 'Password updated.', 'verification-link-sent' => 'A new verification link has been sent.'];
    $flashMsg = session('error') ?? session('success') ?? (session('status') ? ($statusMap[session('status')] ?? session('status')) : null);
@endphp
@if($flashMsg)
    <div id="flash" class="fixed z-50 top-20 right-5 toast">
        <div class="flex items-center gap-3 px-5 py-3 text-sm font-semibold text-white rounded-xl shadow-2xl {{ session('error') ? 'bg-red-600' : 'bg-green-600' }}">
            {{ $flashMsg }}
        </div>
    </div>
    <script>setTimeout(() => document.getElementById('flash')?.remove(), 4000);</script>
@endif

<main class="flex-1 pt-[72px]">
    @yield('content')
</main>

<footer class="mt-20 border-t border-white/5 bg-[#0b0c0e]">
    <div class="grid gap-10 px-5 py-12 mx-auto max-w-7xl md:grid-cols-3">
        <div>
            <div class="text-lg font-extrabold">iTrust <span class="text-gray-400">Mobile</span></div>
            <p class="mt-3 text-sm leading-relaxed text-gray-400">Certified second-hand Apple devices in Sri Lanka. Inspected, tested and backed by a 3-month warranty.</p>
        </div>
        <div class="text-sm">
            <div class="mb-3 font-semibold text-white">Explore</div>
            <ul class="space-y-2 text-gray-400">
                <li><a class="hover:text-white" href="{{ route('product') }}">Products</a></li>
                <li><a class="hover:text-white" href="{{ route('about') }}">About us</a></li>
                <li><a class="hover:text-white" href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </div>
        <div class="text-sm">
            <div class="mb-3 font-semibold text-white">Visit us</div>
            <p class="text-gray-400">123 Mobile Street, Colombo 03, Sri Lanka</p>
            <a href="mailto:info@itrust.lk" class="block mt-2 text-gray-300 underline hover:text-white">info@itrust.lk</a>
        </div>
    </div>
    <div class="py-5 text-xs text-center text-gray-500 border-t border-white/5">&copy; {{ date('Y') }} iTrust Mobile. All rights reserved.</div>
</footer>
<script>
    const mb = document.getElementById('menu-btn'), mm = document.getElementById('mobile-menu');
    mb?.addEventListener('click', () => { const open = mm.classList.toggle('hidden') === false; mb.setAttribute('aria-expanded', open); });
</script>
@stack('scripts')
</body>
</html>
