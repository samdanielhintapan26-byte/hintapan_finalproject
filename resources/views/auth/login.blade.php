@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="glass-panel p-8">
            <h1 class="text-3xl font-bold text-white">Login</h1>
            <p class="mt-2 text-sm text-slate-300">Sign in to access your role dashboard.</p>

            <form action="{{ route('login') }}" method="POST" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-200">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none ring-0 placeholder:text-slate-500 focus:border-cyan-300" placeholder="you@example.com">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-200">Password</label>
                    <input type="password" name="password" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none ring-0 placeholder:text-slate-500 focus:border-cyan-300" placeholder="••••••••">
                </div>
                <label class="flex items-center gap-3 text-sm text-slate-300">
                    <input type="checkbox" name="remember" class="rounded border-white/20 bg-slate-950/60 text-cyan-400 focus:ring-cyan-300">
                    Remember me
                </label>
                <button class="w-full rounded-2xl bg-cyan-400 px-4 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300">Login</button>
            </form>

            <p class="mt-6 text-sm text-slate-300">
                No account yet? <a href="{{ route('register') }}" class="font-semibold text-cyan-200 underline underline-offset-4">Register here</a>
            </p>
        </div>
    </div>
@endsection