@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="glass-panel overflow-hidden">
            <div class="p-6">
                <div>
                    <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">Staff Panel</p>
                    <h1 class="mt-2 text-3xl font-bold text-white">Walk-in Refill / Product</h1>
                </div>

                <form action="{{ route('staff.refill.store') }}" method="POST" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label class="mb-2 block text-sm text-slate-200">Type</label>
                        <div class="flex gap-4">
                            <label class="flex cursor-pointer items-center gap-2 rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white transition hover:border-cyan-400/50 has-[:checked]:border-cyan-400 has-[:checked]:bg-cyan-400/10">
                                <input type="radio" name="type_choice" value="refill" checked onchange="toggleType()">
                                Refill
                            </label>
                            <label class="flex cursor-pointer items-center gap-2 rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white transition hover:border-cyan-400/50 has-[:checked]:border-cyan-400 has-[:checked]:bg-cyan-400/10">
                                <input type="radio" name="type_choice" value="product" onchange="toggleType()">
                                Product
                            </label>
                        </div>
                    </div>

                    <div id="refillOptions" class="space-y-4">
                        <label class="mb-2 block text-sm text-slate-200">Refill gallon size</label>
                        <div class="flex gap-4">
                            <label class="flex-1 cursor-pointer rounded-2xl border border-white/10 bg-slate-950/60 p-4 text-center transition hover:border-cyan-400/50 has-[:checked]:border-cyan-400 has-[:checked]:bg-cyan-400/10">
                                <input type="radio" name="refill_type" value="small" checked>
                                <p class="text-lg font-bold text-white">Small</p>
                                <p class="text-sm text-cyan-100">₱25.00</p>
                            </label>
                            <label class="flex-1 cursor-pointer rounded-2xl border border-white/10 bg-slate-950/60 p-4 text-center transition hover:border-cyan-400/50 has-[:checked]:border-cyan-400 has-[:checked]:bg-cyan-400/10">
                                <input type="radio" name="refill_type" value="regular">
                                <p class="text-lg font-bold text-white">Regular</p>
                                <p class="text-sm text-cyan-100">₱30.00</p>
                            </label>
                        </div>
                    </div>

                    <div id="productOptions" class="hidden space-y-4">
                        <label class="mb-2 block text-sm text-slate-200">Select product</label>
                        <select name="product_id" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white">
                            <option value="">-- Choose a product --</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} — ₱{{ number_format((float) $product->price, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm text-slate-200">Quantity</label>
                        <input type="number" id="qtyInput" min="1" name="quantity" value="{{ old('quantity', 1) }}" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white">
                    </div>

                    <div id="totalDisplay" class="text-right text-lg font-semibold text-cyan-100">
                        Total: ₱<span id="totalAmount">25.00</span>
                    </div>

                    <button class="w-full rounded-2xl bg-cyan-400 px-5 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300">Record Sale</button>
                </form>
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
        var productPrices = @json($products->pluck('price', 'id'));

        function toggleType() {
            var isRefill = document.querySelector('input[name="type_choice"]:checked').value === 'refill';
            document.getElementById('refillOptions').classList.toggle('hidden', !isRefill);
            document.getElementById('productOptions').classList.toggle('hidden', isRefill);

            document.querySelectorAll('input[name="refill_type"]').forEach(function(r) { r.disabled = !isRefill; });
            document.querySelector('select[name="product_id"]').disabled = isRefill;

            if (!isRefill) {
                document.querySelector('input[name="refill_type"][value="small"]').checked = true;
            } else {
                document.querySelector('select[name="product_id"]').value = '';
            }

            updateTotal();
        }

        function updateTotal() {
            var qty = parseInt(document.getElementById('qtyInput').value) || 1;
            var isRefill = document.querySelector('input[name="type_choice"]:checked').value === 'refill';
            var total;

            if (isRefill) {
                var price = document.querySelector('input[name="refill_type"]:checked').value === 'small' ? 25 : 30;
                total = price * qty;
            } else {
                var pid = document.querySelector('select[name="product_id"]').value;
                var price = productPrices[pid] || 0;
                total = price * qty;
            }

            document.getElementById('totalAmount').textContent = total.toFixed(2);
        }

        document.getElementById('qtyInput').addEventListener('input', updateTotal);
        document.querySelectorAll('input[name="refill_type"]').forEach(function(r) { r.addEventListener('change', updateTotal); });
        document.querySelector('select[name="product_id"]').addEventListener('change', updateTotal);
        updateTotal();
    </script>
@endsection
