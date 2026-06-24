@extends('layouts.app')

@section('content')
    <div class="space-y-8">
        <div>
            <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">Staff Panel</p>
            <h1 class="mt-2 text-4xl font-bold text-white">Customer Orders</h1>
        </div>

        <div class="glass-panel p-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-white/10 text-left text-sm">
                <thead class="bg-white/5 text-slate-300">
                    <tr>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Product</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Quantity</th>
                        <th class="px-4 py-3">Payment</th>
                        <th class="px-4 py-3">Progress</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @php
                        $steps = ['pending', 'preparing', 'ongoing', 'delivered'];
                        $nextMap = ['pending' => 'preparing', 'preparing' => 'ongoing', 'ongoing' => 'delivered'];
                    @endphp
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-4 py-3 text-white">{{ $order->customer_name }}</td>
                            <td class="px-4 py-3 text-slate-200">{{ $order->product?->name }}</td>
                            <td class="px-4 py-3 text-slate-200">{{ ucfirst($order->order_type) }}</td>
                            <td class="px-4 py-3 text-slate-200">{{ $order->quantity }}</td>
                            <td class="px-4 py-3 text-slate-200">
                                @if ($order->payment_method === 'gcash')
                                    <span class="text-cyan-100">G Cash</span>
                                    <button onclick="showGCash({{ $order->id }})" class="ml-1 rounded-full bg-cyan-400/20 px-2 py-0.5 text-xs font-semibold text-cyan-200 transition hover:bg-cyan-400/30">View Details</button>
                                @else
                                    Cash
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1">
                                    @foreach ($steps as $i => $step)
                                        @php
                                            $currentIdx = array_search($order->status, $steps);
                                            $stepIdx = array_search($step, $steps);
                                            $isReached = $stepIdx <= $currentIdx;
                                            $isCurrent = $step === $order->status;
                                            $nextStep = $nextMap[$order->status] ?? null;
                                            $isClickable = $step === $nextStep;
                                        @endphp
                                        @if ($i > 0)
                                            <div class="h-px w-4 {{ $isReached ? 'bg-cyan-400' : 'bg-white/10' }}"></div>
                                        @endif
                                        @if ($isClickable)
                                            <form action="{{ route('staff.orders.status', $order) }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="status" value="{{ $step }}">
                                                <button class="rounded-full border border-cyan-400/50 px-3 py-1 text-xs font-semibold text-cyan-200 transition hover:bg-cyan-400/20">
                                                    {{ ucfirst($step) }}
                                                </button>
                                            </form>
                                        @else
                                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                                @if ($isCurrent)
                                                    bg-cyan-400/20 text-cyan-100 border border-cyan-400/30
                                                @elseif ($isReached)
                                                    bg-emerald-400/20 text-emerald-200 border border-emerald-400/30
                                                @else
                                                    bg-white/5 text-slate-500 border border-white/10
                                                @endif">
                                                {{ ucfirst($step) }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-300">No customer orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div id="gcashDetailModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-950/80 backdrop-blur-sm" onclick="if(event.target===this)closeGCashDetail()">
        <div class="mx-4 w-full max-w-md rounded-3xl border border-white/10 bg-slate-900 p-6 shadow-2xl">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-white">G Cash Payment Details</h2>
                <button onclick="closeGCashDetail()" class="text-slate-400 transition hover:text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div id="gcashDetailContent" class="mt-6 space-y-4">
            </div>
        </div>
    </div>

    @php
        $gcashData = $orders->where('payment_method', 'gcash')->mapWithKeys(function ($o) {
            return [$o->id => [
                'reference_number' => $o->reference_number,
                'proof_url' => $o->proof_of_payment ? asset('storage/' . $o->proof_of_payment) : null,
            ]];
        });
    @endphp

    <script>
        var gcashOrders = @json($gcashData);

        function showGCash(id) {
            var data = gcashOrders[id];
            if (!data) return;
            var html = '';
            if (data.proof_url) {
                html += '<div><label class="mb-2 block text-sm text-slate-200">Proof of Payment</label>';
                html += '<img src="' + data.proof_url + '" alt="Proof of payment" class="w-full rounded-2xl border border-white/10 object-cover"></div>';
            }
            html += '<div><label class="mb-2 block text-sm text-slate-200">Reference Number</label>';
            html += '<p class="rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white">' + (data.reference_number || 'N/A') + '</p></div>';
            document.getElementById('gcashDetailContent').innerHTML = html;
            document.getElementById('gcashDetailModal').classList.remove('hidden');
        }

        function closeGCashDetail() {
            document.getElementById('gcashDetailModal').classList.add('hidden');
        }
    </script>
@endsection