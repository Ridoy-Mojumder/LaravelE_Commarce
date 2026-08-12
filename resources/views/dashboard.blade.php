@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-header', 'Dashboard Overview')

@section('content')

    <!-- Top Statistics Cards -->
    <div class="mb-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <div class="card flex items-center gap-5 transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex h-13.5 w-13.5 items-center justify-center rounded-2xl bg-indigo-100 text-[22px] text-indigo-700">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-[13px] font-semibold text-slate-500">Total Products</span>
                <span class="mt-1 text-2xl font-extrabold text-slate-900">{{ $totalProducts }}</span>
            </div>
        </div>

        <div class="card flex items-center gap-5 transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex h-13.5 w-13.5 items-center justify-center rounded-2xl bg-orange-100 text-[22px] text-orange-700">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-[13px] font-semibold text-slate-500">Cart Items</span>
                <span class="mt-1 text-2xl font-extrabold text-slate-900">{{ $cartCount }}</span>
            </div>
        </div>

        <div class="card flex items-center gap-5 transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex h-13.5 w-13.5 items-center justify-center rounded-2xl bg-purple-100 text-[22px] text-purple-700">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-[13px] font-semibold text-slate-500">Total Orders</span>
                <span class="mt-1 text-2xl font-extrabold text-slate-900">{{ $totalOrders }}</span>
            </div>
        </div>

        <div class="card flex items-center gap-5 transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex h-13.5 w-13.5 items-center justify-center rounded-2xl bg-emerald-100 text-[22px] text-emerald-700">
                <i class="fa-solid fa-dollar-sign"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-[13px] font-semibold text-slate-500">Total Sales</span>
                <span class="mt-1 text-2xl font-extrabold text-slate-900">${{ number_format($totalRevenue, 2) }}</span>
            </div>
        </div>
    </div>

    <!-- Main Grid Section -->
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <!-- Recent Orders Table -->
        <div class="card lg:col-span-2">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fa-solid fa-clock-rotate-left text-indigo-600"></i>
                    Recent Orders
                </h3>
                <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">View All Orders</a>
            </div>

            <div class="w-full overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr>
                            <th class="border-b border-slate-200 bg-slate-50 px-4 py-3 text-xs font-bold tracking-wide text-slate-500 uppercase">Order No</th>
                            <th class="border-b border-slate-200 bg-slate-50 px-4 py-3 text-xs font-bold tracking-wide text-slate-500 uppercase">Customer</th>
                            <th class="border-b border-slate-200 bg-slate-50 px-4 py-3 text-xs font-bold tracking-wide text-slate-500 uppercase">Items</th>
                            <th class="border-b border-slate-200 bg-slate-50 px-4 py-3 text-xs font-bold tracking-wide text-slate-500 uppercase">Total</th>
                            <th class="border-b border-slate-200 bg-slate-50 px-4 py-3 text-xs font-bold tracking-wide text-slate-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr class="last:[&>td]:border-b-0">
                                <td class="border-b border-slate-200 px-4 py-4 text-sm text-slate-900">
                                    <strong>#{{ $order->order_number }}</strong>
                                </td>
                                <td class="border-b border-slate-200 px-4 py-4 text-sm text-slate-900">{{ $order->customer_name }}</td>
                                <td class="border-b border-slate-200 px-4 py-4 text-sm text-slate-900">{{ $order->items->sum('quantity') }} items</td>
                                <td class="border-b border-slate-200 px-4 py-4 text-sm font-bold text-slate-900">${{ number_format($order->total_amount, 2) }}</td>
                                <td class="border-b border-slate-200 px-4 py-4 text-sm">
                                    <span class="badge badge-success">{{ $order->status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                                    <i class="fa-solid fa-inbox mb-2 block text-3xl"></i>
                                    No orders placed yet. Add items to your cart and place an order!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Featured Products Side Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fa-solid fa-star text-amber-500"></i>
                    Featured Products
                </h3>
                <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">View Catalog</a>
            </div>

            <div class="flex flex-col gap-4">
                @forelse($featuredProducts as $product)
                    <div class="flex items-center gap-4 rounded-xl border border-slate-200 p-3 transition hover:bg-slate-50">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-12.5 w-12.5 rounded-lg object-cover">
                        <div class="flex-1">
                            <h4 class="text-sm font-bold text-slate-900">{{ $product->name }}</h4>
                            <span class="mt-0.5 text-[13px] font-bold text-indigo-600">${{ number_format($product->price, 2) }}</span>
                        </div>
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm" title="Add to Cart">
                                <i class="fa-solid fa-cart-plus"></i>
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-[13px] text-slate-500">No products available.</p>
                @endforelse
            </div>
        </div>
    </div>

@endsection