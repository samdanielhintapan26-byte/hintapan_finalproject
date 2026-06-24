@extends('layouts.app')

@section('content')
    <div class="grid gap-8 lg:grid-cols-[1fr_1fr]">
        <div class="glass-panel p-6">
            <h2 class="text-2xl font-bold text-white">Manual add staff</h2>
            <p class="mt-2 text-sm text-slate-300">Fill in the details to add a staff member manually.</p>

            <form action="{{ route('admin.staffs.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-300">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-slate-200 placeholder-slate-500 focus:border-cyan-400 focus:outline-none">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-300">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-slate-200 placeholder-slate-500 focus:border-cyan-400 focus:outline-none">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-300">Password</label>
                    <input type="password" name="password" required
                        class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-slate-200 placeholder-slate-500 focus:border-cyan-400 focus:outline-none">
                </div>
                <button class="rounded-2xl bg-cyan-400 px-5 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300">Add staff</button>
            </form>
        </div>

        <div class="glass-panel p-6">
            <h2 class="text-2xl font-bold text-white">Bulk add staff</h2>
            <p class="mt-2 text-sm text-slate-300">Upload an Excel or CSV file with headings: name, email, password.</p>

            <form action="{{ route('admin.staffs.import') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4">
                @csrf
                <input type="file" name="staff_file" accept=".xlsx,.xls,.csv"
                    class="block w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-slate-200 file:mr-4 file:rounded-full file:border-0 file:bg-cyan-400 file:px-4 file:py-2 file:font-semibold file:text-slate-950">
                <div class="flex gap-3">
                    <button class="flex-1 rounded-2xl bg-cyan-400 px-5 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300">Import staff</button>
                    <a href="{{ route('admin.staffs.template') }}" class="rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:bg-white/10">Download Template</a>
                </div>
            </form>
        </div>
    </div>

    <div class="mt-8">
        <div class="glass-panel p-6">
            <h2 class="text-2xl font-bold text-white">Staff list</h2>
            <div class="mt-5 overflow-hidden rounded-2xl border border-white/10">
                <table class="min-w-full divide-y divide-white/10 text-left text-sm">
                    <thead class="bg-white/5 text-slate-300">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Created</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($staffs as $staff)
                            <tr>
                                <td class="px-4 py-3 text-white">{{ $staff->name }}</td>
                                <td class="px-4 py-3 text-slate-200">{{ $staff->email }}</td>
                                <td class="px-4 py-3 text-slate-200">{{ $staff->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-slate-300">No staff records yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection