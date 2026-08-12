@extends('layouts.app')

@section('title', 'Orders History')
@section('page-header', 'Orders History')

@section('styles')
<style>
    .orders-list {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .order-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: box-shadow 0.2s ease;
    }

    .order-card:hover {
        box-shadow: var(--shadow-md);
    }

    .order-header {
        background-color: #f8fafc;
        padding: 20px 24px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }

    .order-meta {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .order-number {
        font-size: 16px;
        font-weight: 800;
        color: var(--primary);
    }

    .order-date {
        font-size: 13px;
        color: var(--text-muted);
    }

    .order-total-badge {
        font-size: 18px;
        font-weight: 800;
        color: var(--text-main);
    }

    .badge-completed {
        background-color: #d1fae5;
        color: #047857;
        font-weight: 700;
        font-size: 12px;
        padding: 4px 12px;
        border-radius: 20px;
    }

    .order-body {
        padding: 24px;
    }

    .customer-info-bar {
        display: flex;
        align-items: center;
        gap: 24px;
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px dashed var(--border-color);
    }

    .customer-info-bar strong {
        color: var(--text-main);
    }

    .order-items-table {
        width: 100%;
        border-collapse: collapse;
    }

    .order-items-table th {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-muted);
        padding: 10px 14px;
        background-color: #f8fafc;
        border-bottom: 1px solid var(--border-color);
        text-align: left;
    }

    .order-items-table td {
        padding: 12px 14px;
        font-size: 14px;
        border-bottom: 1px solid var(--border-color);
    }

    .order-items-table tr:last-child td {
        border-bottom: none;
    }
</style>
@section('content')

    <div class="orders-list">
        @forelse($orders as $order)
            <div class="order-card">
                <div class="order-header">
                    <div class="order-meta">
                        <span class="order-number">#{{ $order->order_number }}</span>
                        <span class="order-date">
                            <i class="fa-regular fa-calendar" style="margin-right: 4px;"></i>
                            {{ $order->created_at->format('M d, Y • h:i A') }}
                        </span>
                        <span class="badge-completed">
                            <i class="fa-solid fa-check-circle" style="margin-right: 4px;"></i> {{ $order->status }}
                        </span>
                    </div>

                    <div class="order-total-badge">
                        ${{ number_format($order->total_amount, 2) }}
                    </div>
                </div>

                <div class="order-body">
                    <div class="customer-info-bar">
                        <div><i class="fa-regular fa-user"></i> Customer: <strong>{{ $order->customer_name }}</strong></div>
                        <div><i class="fa-regular fa-envelope"></i> Email: <strong>{{ $order->customer_email }}</strong></div>
                        <div><i class="fa-solid fa-boxes-stacked"></i> Items Count: <strong>{{ $order->items->sum('quantity') }}</strong></div>
                    </div>

                    <h4 style="font-size: 14px; font-weight: 700; margin-bottom: 12px; color: var(--text-main);">
                        Ordered Products Breakdown:
                    </h4>

                    <div style="overflow-x: auto;">
                        <table class="order-items-table">
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th>Unit Price</th>
                                    <th>Quantity</th>
                                    <th style="text-align: right;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td><strong>{{ $item->product_name }}</strong></td>
                                        <td>${{ number_format($item->price, 2) }}</td>
                                        <td>x{{ $item->quantity }}</td>
                                        <td style="text-align: right;"><strong>${{ number_format($item->subtotal, 2) }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 64px 24px; background: white; border-radius: var(--radius-lg); border: 1px solid var(--border-color);">
                <i class="fa-solid fa-receipt" style="font-size: 64px; color: #cbd5e1; margin-bottom: 20px; display: block;"></i>
                <h2 style="font-size: 22px; font-weight: 700; color: var(--text-main); margin-bottom: 8px;">No Orders Placed Yet</h2>
                <p style="color: var(--text-muted); font-size: 15px; margin-bottom: 24px;">When you purchase items from the cart, your orders will be safely tracked here.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                    <i class="fa-solid fa-store"></i> Start Shopping
                </a>
            </div>
        @endforelse
    </div>

@endsection
