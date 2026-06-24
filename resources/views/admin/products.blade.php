@extends('layouts.app')

@section('content')
    <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr]">
        <div class="glass-panel p-6">
            <h1 class="text-3xl font-bold text-white">Add product</h1>
            <p class="mt-2 text-sm text-slate-300">Success and error messages will appear after submission.</p>

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="mb-2 block text-sm text-slate-200">Product name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white">
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm text-slate-200">Quantity</label>
                        <input type="number" min="0" name="quantity" value="{{ old('quantity', 0) }}" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm text-slate-200">Price</label>
                        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', 0) }}" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white">
                    </div>
                </div>
                <div>
                    <label class="mb-2 block text-sm text-slate-200">Description</label>
                    <textarea name="description" rows="4" class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white">{{ old('description') }}</textarea>
                </div>
                <div>
                    <label class="mb-2 block text-sm text-slate-200">Image</label>
                    <input type="file" name="image" accept="image/*" class="block w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-slate-200 file:mr-4 file:rounded-full file:border-0 file:bg-cyan-400 file:px-4 file:py-2 file:font-semibold file:text-slate-950">
                </div>
                <button class="rounded-2xl bg-cyan-400 px-5 py-3 font-semibold text-slate-950 transition hover:bg-cyan-300">Save product</button>
            </form>
        </div>

        <div class="glass-panel p-6">
            <h2 class="text-2xl font-bold text-white">Product list</h2>
            <div class="mt-5 grid gap-4 md:grid-cols-2">
                @forelse ($products as $product)
                    <div class="overflow-hidden rounded-3xl border border-white/10 bg-white/5">
                        @if ($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="h-44 w-full object-cover">
                        @endif
                        <div class="space-y-2 p-4">
                            <div class="flex items-start justify-between gap-4">
                                <h3 class="text-lg font-semibold text-white">{{ $product->name }}</h3>
                                <span class="rounded-full bg-cyan-400/20 px-3 py-1 text-xs font-semibold text-cyan-100">{{ $product->quantity }} left</span>
                            </div>
                            <p class="text-sm text-slate-300">{{ $product->description }}</p>
                            <p class="font-semibold text-cyan-100">₱{{ number_format((float) $product->price, 2) }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-slate-300">No products yet.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection