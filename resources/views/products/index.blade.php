@extends('layouts.app')

@section('title', 'Products')
@section('page-header', 'Product Catalog')

@section('content')
    <div class="mb-7 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('products.index') }}"
               class="btn {{ empty($category) || $category === 'All' ? 'btn-primary' : 'btn-secondary' }}">
                <i class="fa-solid fa-layer-group"></i>
                <span>All Products</span>
            </a>

            @foreach($categories as $cat)
                <a href="{{ route('products.index', ['category' => $cat]) }}"
                   class="btn {{ $category === $cat ? 'btn-primary' : 'btn-secondary' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i>
            <span>Add Product</span>
        </a>
    </div>

    <div class="grid gap-7 sm:grid-cols-2 xl:grid-cols-3">
        @forelse($products as $product)
            <div class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-250 hover:-translate-y-1 hover:shadow-lg">
                <div class="relative h-52 overflow-hidden bg-slate-100">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">

                    @if($product->badge)
                        <span class="absolute left-3 top-3 inline-flex rounded-full bg-linear-to-r from-red-500 to-orange-500 px-2.5 py-1 text-[11px] font-extrabold uppercase tracking-[0.5px] text-white shadow-sm">
                            {{ $product->badge }}
                        </span>
                    @endif

                    <span class="absolute right-3 top-3 rounded-full bg-slate-900/75 px-2.5 py-1 text-[11px] font-semibold text-white backdrop-blur-sm">
                        {{ $product->category }}
                    </span>
                </div>

                <div class="flex flex-1 flex-col p-5">
                    <h3 class="mb-2 text-base font-bold text-slate-900 leading-snug">{{ $product->name }}</h3>
                    <p class="mb-4 flex-1 text-sm leading-6 text-slate-600">{{ $product->description }}</p>

                    <div class="mt-auto flex items-end justify-between gap-3 border-t border-slate-200 pt-4">
                        <div>
                            <span class="text-xl font-extrabold text-slate-900">${{ number_format($product->price, 2) }}</span>
                            <div class="mt-1 text-[11px] font-semibold text-emerald-700">In Stock ({{ $product->stock }})</div>
                        </div>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fa-solid fa-cart-plus"></i>
                                <span>Add to Cart</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <i class="fa-solid fa-box-open mb-3 block text-5xl text-slate-400"></i>
                <h3 class="text-lg font-bold text-slate-900">No Products Found</h3>
                <p class="mt-1 text-sm text-slate-500">Try selecting a different category.</p>
            </div>
        @endforelse
    </div>
@endsection
