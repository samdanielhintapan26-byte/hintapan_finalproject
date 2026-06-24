@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="glass-panel p-8">
            <h1 class="text-3xl font-bold text-white">Customer Registration</h1>
            <p class="mt-2 text-sm text-slate-300">Create a customer account to place orders and refill requests.</p>

            <form action="{{ route('register') }}" method="POST" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-200">Full name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none focus:border-cyan-300">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-200">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none focus:border-cyan-300">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-200">Password</label>
                    <input type="password" name="password" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none focus:border-cyan-300">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-200">Confirm password</label>
                    <input type="password" name="password_confirmation" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white outline-none focus:border-cyan-300">
                </div>
                <button class="w-full rounded-2xl bg-cyan-400 px-4 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300">Create Account</button>
            </form>

            <p class="mt-6 text-sm text-slate-300">
                Already have an account? <a href="{{ route('login') }}" class="font-semibold text-cyan-200 underline underline-offset-4">Login here</a>
            </p>
        </div>
    </div>
@endsection