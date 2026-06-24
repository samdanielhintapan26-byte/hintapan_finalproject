@extends('layouts.app')

@section('content')
    <div class="space-y-8">
        <div>
            <p class="text-sm uppercase tracking-[0.35em] text-cyan-200">Staff Panel</p>
            <h1 class="mt-2 text-4xl font-bold text-white">Product Inventory</h1>
        </div>

        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($products as $product)
                <div class="glass-panel overflow-hidden">
                    @if ($product->image_path)
                        <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="h-44 w-full object-cover">
                    @endif
                    <div class="space-y-2 p-5">
                        <h3 class="text-lg font-semibold text-white">{{ $product->name }}</h3>
                        <p class="text-sm text-slate-300">{{ $product->description }}</p>
                        <div class="flex items-center justify-between text-sm text-slate-200">
                            <span>Stock: {{ $product->quantity }}</span>
                            <span>₱{{ number_format((float) $product->price, 2) }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-slate-300">No products available.</p>
            @endforelse
        </div>
    </div>
@endsection