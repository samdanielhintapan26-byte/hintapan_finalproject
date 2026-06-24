@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="glass-panel overflow-hidden">
            @if ($product->image_path)
                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="h-64 w-full object-cover">
            @endif

            <div class="p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">{{ $pageTitle }}</p>
                        <h1 class="mt-2 text-3xl font-bold text-white">{{ $product->name }}</h1>
                    </div>
                    <span class="rounded-full bg-cyan-400/20 px-3 py-1 text-xs font-semibold text-cyan-100">₱{{ number_format((float) $product->price, 2) }}</span>
                </div>

                <form id="orderForm" action="{{ $orderType === 'order' ? route('customer.order.store', $product) : route('customer.refill.store', $product) }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm text-slate-200">Customer name</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm text-slate-200">Phone</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white">
                        </div>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm text-slate-200">Address</label>
                        <textarea name="address" rows="3" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white">{{ old('address') }}</textarea>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm text-slate-200">Quantity</label>
                            <input type="number" id="quantityInput" min="1" name="quantity" value="{{ old('quantity', 1) }}" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm text-slate-200">Order type</label>
                            <input type="text" value="{{ ucfirst($orderType) }}" disabled class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-slate-300">
                        </div>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm text-slate-200">Note</label>
                        <textarea name="note" rows="3" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white">{{ old('note') }}</textarea>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm text-slate-200">Payment method</label>
                        <div class="flex gap-4">
                            <label class="flex cursor-pointer items-center gap-2 rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white transition hover:border-cyan-400/50 has-[:checked]:border-cyan-400 has-[:checked]:bg-cyan-400/10">
                                <input type="radio" name="payment_method" value="cash" checked onchange="toggleGCash()">
                                Cash
                            </label>
                            <label class="flex cursor-pointer items-center gap-2 rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white transition hover:border-cyan-400/50 has-[:checked]:border-cyan-400 has-[:checked]:bg-cyan-400/10">
                                <input type="radio" name="payment_method" value="gcash" onchange="toggleGCash()">
                                G Cash
                            </label>
                        </div>
                    </div>

                    <div id="totalDisplay" class="text-right text-lg font-semibold text-cyan-100">
                        Total: ₱<span id="totalAmount">{{ number_format((float) $product->price, 2) }}</span>
                    </div>

                    <button type="button" id="submitBtn" onclick="submitOrder()" class="rounded-2xl bg-cyan-400 px-5 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300">Submit {{ $pageTitle }}</button>
                </form>
            </div>
        </div>
    </div>

    <div id="gcashModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-950/80 backdrop-blur-sm">
        <div class="glass-panel mx-4 w-full max-w-md p-6">
            <h2 class="mb-4 text-xl font-bold text-white">G Cash Payment</h2>

            <div class="mb-4 rounded-2xl border border-cyan-400/20 bg-cyan-400/5 p-4">
                <p class="text-sm text-slate-300">Total Amount</p>
                <p class="text-2xl font-bold text-cyan-100">₱<span id="modalTotalAmount">{{ number_format((float) $product->price, 2) }}</span></p>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="mb-2 block text-sm text-slate-200">Reference number</label>
                    <input type="text" name="reference_number" form="orderForm" value="{{ old('reference_number') }}" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white" placeholder="Enter G Cash reference number">
                </div>
                <div>
                    <label class="mb-2 block text-sm text-slate-200">Proof of payment</label>
                    <input type="file" name="proof_of_payment" form="orderForm" accept="image/*" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white file:mr-3 file:rounded-full file:border-0 file:bg-cyan-400/20 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-cyan-100">
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <button type="button" onclick="closeGCash()" class="flex-1 rounded-2xl border border-white/10 bg-white/5 px-4 py-3 font-semibold text-white transition hover:bg-white/10">Cancel</button>
                <button type="button" onclick="confirmGCash()" class="flex-1 rounded-2xl bg-cyan-400 px-4 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300">Confirm Payment</button>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .has-\[\:checked\]\:border-cyan-400:has(:checked) { border-color: rgba(34,211,238,0.5); }
        .has-\[\:checked\]\:bg-cyan-400\/10:has(:checked) { background-color: rgba(34,211,238,0.1); }
    </style>
    @endpush

    <script>
        var price = {{ (float) $product->price }};

        function updateTotal() {
            var qty = parseInt(document.getElementById('quantityInput').value) || 1;
            var total = (qty * price).toFixed(2);
            document.getElementById('totalAmount').textContent = total;
            document.getElementById('modalTotalAmount').textContent = total;
        }

        document.getElementById('quantityInput').addEventListener('input', updateTotal);
        updateTotal();

        function toggleGCash() {
            var gcash = document.querySelector('input[name="payment_method"]:checked').value === 'gcash';
            if (gcash) {
                document.getElementById('gcashModal').classList.remove('hidden');
            }
        }

        function closeGCash() {
            document.querySelector('input[name="payment_method"][value="cash"]').checked = true;
            document.getElementById('gcashModal').classList.add('hidden');
        }

        function confirmGCash() {
            document.getElementById('orderForm').submit();
        }

        function submitOrder() {
            var gcash = document.querySelector('input[name="payment_method"]:checked').value === 'gcash';
            if (gcash) {
                document.getElementById('gcashModal').classList.remove('hidden');
            } else {
                document.getElementById('orderForm').submit();
            }
        }
    </script>
@endsection
