@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="glass-panel overflow-hidden">
            <div class="p-6">
                <div>
                    <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">Account</p>
                    <h1 class="mt-2 text-3xl font-bold text-white">Profile</h1>
                </div>

                <div class="mt-6 flex flex-col items-center gap-4">
                    <img src="{{ auth()->user()->profile_picture ? asset('storage/' . auth()->user()->profile_picture) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=22d3ee&color=0f172a&bold=true&size=128' }}" alt="" class="h-24 w-24 rounded-full object-cover ring-4 ring-cyan-400/30">
                    <div class="text-center">
                        <p class="text-lg font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="text-sm text-slate-400">{{ auth()->user()->email }}</p>
                        <p class="text-xs text-slate-500 capitalize">{{ auth()->user()->role }}</p>
                    </div>
                </div>

                <div class="mt-6 space-y-4">
                    <form action="{{ route('profile.picture') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <label class="block text-sm font-medium text-slate-300">Change profile picture</label>
                        <input type="file" name="profile_picture" accept="image/*" required class="block w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-slate-200 file:mr-4 file:rounded-full file:border-0 file:bg-cyan-400 file:px-4 file:py-2 file:font-semibold file:text-slate-950">
                        @error('profile_picture') <p class="text-xs text-rose-300">{{ $message }}</p> @enderror
                        <button class="rounded-2xl bg-cyan-400 px-5 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">Upload</button>
                    </form>

                    <hr class="border-white/10">

                    <form action="{{ route('profile.password') }}" method="POST" class="space-y-3">
                        @csrf
                        <label class="block text-sm font-medium text-slate-300">Change password</label>
                        <input type="password" name="current_password" placeholder="Current password" required class="block w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-slate-200 placeholder-slate-500">
                        @error('current_password') <p class="text-xs text-rose-300">{{ $message }}</p> @enderror
                        <input type="password" name="new_password" placeholder="New password" required class="block w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-slate-200 placeholder-slate-500">
                        @error('new_password') <p class="text-xs text-rose-300">{{ $message }}</p> @enderror
                        <input type="password" name="new_password_confirmation" placeholder="Confirm new password" required class="block w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-slate-200 placeholder-slate-500">
                        <button class="rounded-2xl bg-cyan-400 px-5 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">Update password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
