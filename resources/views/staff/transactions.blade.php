@extends('layouts.app')

@section('content')
    <div class="space-y-8">
        <div>
            <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">Staff Panel</p>
            <h1 class="mt-2 text-4xl font-bold text-white">Transaction History</h1>
        </div>

        <div class="glass-panel overflow-hidden">
            <div class="flex border-b border-white/10">
                <button onclick="switchTab('customer')" id="tabCustomer" class="flex-1 px-4 py-3 text-sm font-semibold text-cyan-100 transition bg-cyan-400/10 border-b-2 border-cyan-400">Customer Orders</button>
                <button onclick="switchTab('walkin')" id="tabWalkin" class="flex-1 px-4 py-3 text-sm font-semibold text-slate-400 transition hover:text-white">Walk-in</button>
            </div>

            <div id="customerTab" class="p-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-white/10 text-left text-sm">
                    <thead class="bg-white/5 text-slate-300">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Customer</th>
                            <th class="px-4 py-3">Product</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Quantity</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($customerOrders as $order)
                            <tr>
                                <td class="px-4 py-3 text-slate-200">{{ $order->created_at->format('M d, Y h:i A') }}</td>
                                <td class="px-4 py-3 text-white">{{ $order->customer_name }}</td>
                                <td class="px-4 py-3 text-slate-200">{{ $order->product?->name }}</td>
                                <td class="px-4 py-3 text-slate-200">{{ ucfirst($order->order_type) }}</td>
                                <td class="px-4 py-3 text-slate-200">{{ $order->quantity }}</td>
                                <td class="px-4 py-3 text-slate-200">₱{{ number_format((float) $order->total_price, 2) }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-emerald-400/20 px-3 py-1 text-xs font-semibold text-emerald-200">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-slate-300">No customer transactions yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div id="walkinTab" class="hidden p-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-white/10 text-left text-sm">
                    <thead class="bg-white/5 text-slate-300">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Customer</th>
                            <th class="px-4 py-3">Item</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Quantity</th>
                            <th class="px-4 py-3">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($walkinOrders as $order)
                            <tr>
                                <td class="px-4 py-3 text-slate-200">{{ $order->created_at->format('M d, Y h:i A') }}</td>
                                <td class="px-4 py-3 text-white">{{ $order->customer_name }}</td>
                                <td class="px-4 py-3 text-slate-200">
                                    @if ($order->product)
                                        {{ $order->product->name }}
                                    @elseif ($order->unit_price == 25)
                                        Refill (Small)
                                    @elseif ($order->unit_price == 30)
                                        Refill (Regular)
                                    @else
                                        Refill
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-200">Walk-in</td>
                                <td class="px-4 py-3 text-slate-200">{{ $order->quantity }}</td>
                                <td class="px-4 py-3 text-slate-200">₱{{ number_format((float) $order->total_price, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-300">No walk-in sales yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            var custTab = document.getElementById('customerTab');
            var walkTab = document.getElementById('walkinTab');
            var custBtn = document.getElementById('tabCustomer');
            var walkBtn = document.getElementById('tabWalkin');

            if (tab === 'customer') {
                custTab.classList.remove('hidden');
                walkTab.classList.add('hidden');
                custBtn.className = 'flex-1 px-4 py-3 text-sm font-semibold text-cyan-100 transition bg-cyan-400/10 border-b-2 border-cyan-400';
                walkBtn.className = 'flex-1 px-4 py-3 text-sm font-semibold text-slate-400 transition hover:text-white';
            } else {
                walkTab.classList.remove('hidden');
                custTab.classList.add('hidden');
                walkBtn.className = 'flex-1 px-4 py-3 text-sm font-semibold text-cyan-100 transition bg-cyan-400/10 border-b-2 border-cyan-400';
                custBtn.className = 'flex-1 px-4 py-3 text-sm font-semibold text-slate-400 transition hover:text-white';
            }
        }
    </script>
@endsection
