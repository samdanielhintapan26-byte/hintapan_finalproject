@extends('layouts.app')

@section('content')
    <div class="space-y-8">
        <div>
            <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">Customer Portal</p>
            <h1 class="mt-2 text-4xl font-bold text-white">Available Products</h1>
        </div>

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($products as $product)
                <article class="glass-panel overflow-hidden">
                    @if ($product->image_path)
                        <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="h-48 w-full object-cover">
                    @endif
                    <div class="space-y-4 p-5">
                        <div class="flex items-start justify-between gap-4">
                            <h2 class="text-2xl font-bold text-white">{{ $product->name }}</h2>
                            <span class="rounded-full bg-cyan-400/20 px-3 py-1 text-xs font-semibold text-cyan-100">{{ $product->quantity }} left</span>
                        </div>
                        <p class="text-sm leading-6 text-slate-300">{{ $product->description }}</p>
                        <p class="text-lg font-semibold text-cyan-100">₱{{ number_format((float) $product->price, 2) }}</p>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('customer.order.form', $product) }}" class="rounded-full bg-cyan-400 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">Order Now</a>
                            <a href="{{ route('customer.refill.form', $product) }}" class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/10">Refill Now</a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="text-slate-300">No products available yet.</p>
            @endforelse
        </div>
    </div>
@endsection