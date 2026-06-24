@extends('layouts.app')

@section('content')
    <div class="space-y-8">
        <div>
            <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">Customer Portal</p>
            <h1 class="mt-2 text-4xl font-bold text-white">My Orders</h1>
        </div>

        <div class="glass-panel p-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-white/10 text-left text-sm">
                <thead class="bg-white/5 text-slate-300">
                    <tr>
                        <th class="px-4 py-3">Product</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Quantity</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-4 py-3 text-white">{{ $order->product?->name }}</td>
                            <td class="px-4 py-3 text-slate-200">{{ ucfirst($order->order_type) }}</td>
                            <td class="px-4 py-3 text-slate-200">{{ $order->quantity }}</td>
                            <td class="px-4 py-3">
                                @if ($order->status === 'ongoing')
                                    <form action="{{ route('customer.orders.received', $order) }}" method="POST" class="inline">
                                        @csrf
                                        <button class="rounded-full bg-emerald-400 px-4 py-1 text-xs font-semibold text-slate-950 transition hover:bg-emerald-300">Received</button>
                                    </form>
                                @else
                                    <span class="rounded-full bg-white/5 px-3 py-1 text-xs font-semibold text-slate-300">{{ ucfirst($order->status) }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-200">₱{{ number_format((float) $order->total_price, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-300">You do not have any orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection