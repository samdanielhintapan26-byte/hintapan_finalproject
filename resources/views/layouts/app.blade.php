<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Water Refilling by Hintapan' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen text-slate-100">
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="hero-orb -left-20 top-10 h-72 w-72 bg-cyan-500/30"></div>
        <div class="hero-orb right-0 top-32 h-96 w-96 bg-emerald-400/20"></div>
        <div class="hero-orb bottom-0 left-1/3 h-80 w-80 bg-sky-500/20"></div>
    </div>

    <header class="relative z-10 border-b border-white/10 bg-slate-950/70 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="text-lg font-bold tracking-[0.25em] uppercase text-cyan-200">
                Water Refilling by Hintapan
            </a>

            <nav class="flex flex-wrap items-center gap-3 text-sm font-medium text-slate-200">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="rounded-full border border-white/10 px-4 py-2 transition hover:bg-white/10">Dashboard</a>
                        <a href="{{ route('admin.staffs') }}" class="rounded-full border border-white/10 px-4 py-2 transition hover:bg-white/10">Staffs</a>
                        <a href="{{ route('admin.products') }}" class="rounded-full border border-white/10 px-4 py-2 transition hover:bg-white/10">Products</a>
                        <a href="{{ route('admin.reports') }}" class="rounded-full border border-white/10 px-4 py-2 transition hover:bg-white/10">Reports</a>
                    @elseif(auth()->user()->role === 'staff')
                        <a href="{{ route('staff.orders') }}" class="rounded-full border border-white/10 px-4 py-2 transition hover:bg-white/10">Orders</a>
                        <a href="{{ route('staff.transactions') }}" class="rounded-full border border-white/10 px-4 py-2 transition hover:bg-white/10">Transactions</a>
                        <a href="{{ route('staff.refill') }}" class="rounded-full border border-white/10 px-4 py-2 transition hover:bg-white/10">Refill</a>
                        <a href="{{ route('staff.products') }}" class="rounded-full border border-white/10 px-4 py-2 transition hover:bg-white/10">Products</a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="rounded-full border border-white/10 px-4 py-2 transition hover:bg-white/10">Dashboard</a>
                        <a href="{{ route('customer.products') }}" class="rounded-full border border-white/10 px-4 py-2 transition hover:bg-white/10">Products</a>
                        <a href="{{ route('customer.orders') }}" class="rounded-full border border-white/10 px-4 py-2 transition hover:bg-white/10">My Orders</a>
                        <a href="{{ route('customer.transactions') }}" class="rounded-full border border-white/10 px-4 py-2 transition hover:bg-white/10">Transactions</a>
                    @endif

                    <a href="{{ route('profile') }}" class="rounded-full border border-white/10 px-4 py-2 transition hover:bg-white/10">Profile</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-full bg-cyan-400 px-4 py-2 font-semibold text-slate-950 transition hover:bg-cyan-300">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-full border border-white/10 px-4 py-2 transition hover:bg-white/10">Login</a>
                    <a href="{{ route('register') }}" class="rounded-full bg-cyan-400 px-4 py-2 font-semibold text-slate-950 transition hover:bg-cyan-300">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="relative z-10 mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-400/30 bg-emerald-500/15 px-4 py-3 text-emerald-100">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-2xl border border-rose-400/30 bg-rose-500/15 px-4 py-3 text-rose-100">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-amber-400/30 bg-amber-500/15 px-4 py-3 text-amber-50">
                <ul class="space-y-1 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
