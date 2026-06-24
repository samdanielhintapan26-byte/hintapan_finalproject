<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Water Refilling by Hintapan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden text-slate-100">
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="hero-orb -left-20 top-10 h-72 w-72 bg-cyan-500/30"></div>
        <div class="hero-orb right-0 top-32 h-96 w-96 bg-emerald-400/20"></div>
        <div class="hero-orb bottom-0 left-1/3 h-80 w-80 bg-sky-500/20"></div>
        <div class="hero-orb -right-20 bottom-40 h-64 w-64 bg-cyan-400/15"></div>
    </div>

    <header class="relative z-10 border-b border-white/10 bg-slate-950/70 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="text-lg font-bold tracking-[0.25em] uppercase text-cyan-200">
                Hintapan
            </a>
            <nav class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="rounded-full border border-white/10 px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10">Login</a>
                <a href="{{ route('register') }}" class="rounded-full bg-cyan-400 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">Get Started</a>
            </nav>
        </div>
    </header>

    <main class="relative z-10 mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <section class="grid gap-12 lg:grid-cols-[1.3fr_0.7fr] lg:items-center">
            <div class="space-y-8">
                <div class="inline-flex items-center gap-2 rounded-full border border-cyan-300/20 bg-cyan-300/10 px-4 py-2 text-sm text-cyan-100">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-cyan-300"></span>
                    Water refilling management system
                </div>

                <div class="space-y-6">
                    <h1 class="max-w-3xl text-5xl font-black leading-tight tracking-tight text-white sm:text-6xl lg:text-7xl">
                        Pure Water,
                        <span class="bg-gradient-to-r from-cyan-200 to-emerald-200 bg-clip-text text-transparent">Simplified</span>
                        Management
                    </h1>
                    <p class="max-w-2xl text-lg leading-relaxed text-slate-300">
                        Manage staff, inventory, daily sales, and customer orders in one seamless platform. 
                        From refill requests to doorstep delivery — every drop is tracked.
                    </p>
                </div>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('register') }}" class="rounded-full bg-cyan-400 px-8 py-3.5 font-semibold text-slate-950 shadow-lg shadow-cyan-400/25 transition hover:bg-cyan-300 hover:shadow-cyan-300/30">Create Account</a>
                    <a href="{{ route('login') }}" class="rounded-full border border-white/15 bg-white/5 px-8 py-3.5 font-semibold text-white backdrop-blur-sm transition hover:bg-white/10">Sign In</a>
                </div>

                <div class="flex flex-wrap gap-6 pt-4 text-sm text-slate-400">
                    <span class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Admin dashboard
                    </span>
                    <span class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Staff management
                    </span>
                    <span class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Walk-in sales
                    </span>
                    <span class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Order tracking
                    </span>
                </div>
            </div>

            <div class="space-y-4">
                <div class="glass-panel overflow-hidden p-6 shadow-[0_20px_80px_rgba(8,145,178,0.15)]">
                    <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">System Overview</p>
                    <div class="mt-6 space-y-3">
                        <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                            <span class="text-sm text-slate-300">Platform</span>
                            <span class="text-sm font-semibold text-cyan-100">Laravel + MySQL</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                            <span class="text-sm text-slate-300">Admin login</span>
                            <span class="text-sm font-semibold text-cyan-100">admin@gmail.com</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                            <span class="text-sm text-slate-300">Password</span>
                            <span class="text-sm font-semibold text-cyan-100">admin123</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                            <span class="text-sm text-slate-300">Status</span>
                            <span class="flex items-center gap-1.5 text-sm font-semibold text-emerald-300">
                                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                                Active
                            </span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="glass-panel p-4 text-center">
                        <p class="text-2xl font-bold text-white">3</p>
                        <p class="text-xs text-slate-400">User Roles</p>
                    </div>
                    <div class="glass-panel p-4 text-center">
                        <p class="text-2xl font-bold text-white">3</p>
                        <p class="text-xs text-slate-400">Status Steps</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="mt-24">
            <div class="text-center">
                <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">How It Works</p>
                <h2 class="mt-3 text-3xl font-bold text-white">Three simple roles, one complete workflow</h2>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                <div class="glass-panel p-6">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-400/20 text-cyan-200">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-white">Admin</h3>
                    <p class="mt-2 text-sm text-slate-300">Manage staff accounts, import in bulk via Excel/CSV, oversee products, and view daily sales reports.</p>
                </div>
                <div class="glass-panel p-6">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-400/20 text-emerald-200">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-white">Staff</h3>
                    <p class="mt-2 text-sm text-slate-300">Process orders, update status step by step, record walk-in refills, and view transaction history.</p>
                </div>
                <div class="glass-panel p-6">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-400/20 text-sky-200">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 10-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-white">Customer</h3>
                    <p class="mt-2 text-sm text-slate-300">Browse products, place orders or refill requests, track status, and confirm delivery on receipt.</p>
                </div>
            </div>
        </section>

        <section class="mt-24">
            <div class="glass-panel overflow-hidden p-8 text-center shadow-[0_20px_80px_rgba(8,145,178,0.1)]">
                <h2 class="text-2xl font-bold text-white">Ready to streamline your water refilling business?</h2>
                <p class="mt-3 text-slate-300">Join Hintapan and take control of your operations today.</p>
                <div class="mt-6 flex flex-wrap justify-center gap-4">
                    <a href="{{ route('register') }}" class="rounded-full bg-cyan-400 px-8 py-3 font-semibold text-slate-950 shadow-lg shadow-cyan-400/25 transition hover:bg-cyan-300">Get Started</a>
                    <a href="{{ route('login') }}" class="rounded-full border border-white/15 bg-white/5 px-8 py-3 font-semibold text-white transition hover:bg-white/10">Sign In</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="relative z-10 border-t border-white/10 py-8 text-center text-sm text-slate-500">
        &copy; {{ date('Y') }} Water Refilling by Hintapan. All rights reserved.
    </footer>
</body>
</html>
