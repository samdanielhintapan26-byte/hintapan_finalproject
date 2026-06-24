@extends('layouts.app')

@section('content')
    <div class="space-y-8">
        <div>
            <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">Admin Panel</p>
            <h1 class="mt-2 text-4xl font-bold text-white">Dashboard</h1>
        </div>

        <div class="grid gap-4 md:grid-cols-4">
            <div class="glass-panel p-5">
                <p class="text-sm text-slate-300">Staffs</p>
                <p class="mt-3 text-3xl font-bold text-white">{{ $staffCount }}</p>
            </div>
            <div class="glass-panel p-5">
                <p class="text-sm text-slate-300">Products</p>
                <p class="mt-3 text-3xl font-bold text-white">{{ $productCount }}</p>
            </div>
            <div class="glass-panel p-5">
                <p class="text-sm text-slate-300">Orders today</p>
                <p class="mt-3 text-3xl font-bold text-white">{{ $orderCount }}</p>
            </div>
            <div class="glass-panel p-5">
                <p class="text-sm text-slate-300">Total sales today</p>
                <p class="mt-3 text-3xl font-bold text-white">₱{{ number_format((float) $totalSales, 2) }}</p>
            </div>
        </div>

        <div class="glass-panel p-6">
            <h2 class="text-xl font-semibold text-white">Sales by product today</h2>
            <div class="mt-5 overflow-hidden rounded-2xl border border-white/10">
                <table class="min-w-full divide-y divide-white/10 text-left text-sm">
                    <thead class="bg-white/5 text-slate-300">
                        <tr>
                            <th class="px-4 py-3">Product</th>
                            <th class="px-4 py-3">Quantity sold</th>
                            <th class="px-4 py-3">Sales</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($salesByProduct as $item)
                            <tr>
                                <td class="px-4 py-3 text-white">{{ $item->product?->name ?? 'Unknown product' }}</td>
                                <td class="px-4 py-3 text-slate-200">{{ $item->total_quantity }}</td>
                                <td class="px-4 py-3 text-slate-200">₱{{ number_format((float) $item->total_sales, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-slate-300">No sales recorded today.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection