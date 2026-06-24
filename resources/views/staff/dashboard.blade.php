@extends('layouts.app')

@section('content')
    <div class="space-y-8">
        <div>
            <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">Staff Panel</p>
            <h1 class="mt-2 text-4xl font-bold text-white">Dashboard</h1>
        </div>

        <div class="grid gap-4 md:grid-cols-4">
            <div class="glass-panel p-5">
                <p class="text-sm text-slate-300">Total orders</p>
                <p class="mt-3 text-3xl font-bold text-white">{{ $totalOrders }}</p>
            </div>
            <div class="glass-panel p-5">
                <p class="text-sm text-slate-300">Pending</p>
                <p class="mt-3 text-3xl font-bold text-amber-200">{{ $pendingOrders }}</p>
            </div>
            <div class="glass-panel p-5">
                <p class="text-sm text-slate-300">Preparing</p>
                <p class="mt-3 text-3xl font-bold text-sky-200">{{ $preparingOrders }}</p>
            </div>
            <div class="glass-panel p-5">
                <p class="text-sm text-slate-300">Ongoing</p>
                <p class="mt-3 text-3xl font-bold text-emerald-200">{{ $ongoingOrders }}</p>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <div class="glass-panel p-6">
                <h2 class="text-xl font-semibold text-white">Quick Links</h2>
                <div class="mt-5 space-y-3">
                    <a href="{{ route('staff.orders') }}"
                        class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/5 px-5 py-4 transition hover:bg-white/10">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-cyan-400/20 text-cyan-200">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </span>
                        <div>
                            <p class="font-semibold text-white">Customer Orders</p>
                            <p class="text-sm text-slate-300">Manage and update order status</p>
                        </div>
                    </a>
                    <a href="{{ route('staff.transactions') }}"
                        class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/5 px-5 py-4 transition hover:bg-white/10">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-400/20 text-emerald-200">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01M12 5l7 7-7 7-7-7 7-7z" />
                            </svg>
                        </span>
                        <div>
                            <p class="font-semibold text-white">Transactions</p>
                            <p class="text-sm text-slate-300">View customer and walk-in transactions</p>
                        </div>
                    </a>
                    <a href="{{ route('staff.refill') }}"
                        class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/5 px-5 py-4 transition hover:bg-white/10">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-sky-400/20 text-sky-200">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </span>
                        <div>
                            <p class="font-semibold text-white">Walk-in Refill</p>
                            <p class="text-sm text-slate-300">Record walk-in refill and product sales</p>
                        </div>
                    </a>
                    <a href="{{ route('staff.products') }}"
                        class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/5 px-5 py-4 transition hover:bg-white/10">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-amber-400/20 text-amber-200">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </span>
                        <div>
                            <p class="font-semibold text-white">Products</p>
                            <p class="text-sm text-slate-300">Browse available inventory</p>
                        </div>
                    </a>
                </div>
            </div>

            <div class="glass-panel p-6">
                <h2 class="text-xl font-semibold text-white">Recent Orders</h2>
                <div class="mt-5 space-y-3">
                    @forelse ($recentOrders as $order)
                        <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/5 px-4 py-3">
                            <div>
                                <p class="font-semibold text-white">{{ $order->customer_name }}</p>
                                <p class="text-xs text-slate-400">{{ $order->product?->name }} &middot; {{ ucfirst($order->order_type) }}</p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                @if($order->status === 'pending') bg-amber-400/20 text-amber-200
                                @elseif($order->status === 'preparing') bg-sky-400/20 text-sky-200
                                @elseif($order->status === 'ongoing') bg-emerald-400/20 text-emerald-200
                                @else bg-slate-400/20 text-slate-200
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-300">No orders yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
