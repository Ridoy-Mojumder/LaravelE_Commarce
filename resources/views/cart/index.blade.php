@extends('layouts.app')

@section('title', 'Shopping Cart')
@section('page-header', 'Your Shopping Cart')

@section('styles')
<style>
    .cart-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 32px;
    }

    @media (max-width: 1024px) {
        .cart-grid {
            grid-template-columns: 1fr;
        }
    }

    .card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 24px;
        box-shadow: var(--shadow-sm);
    }

    .cart-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .cart-item-row {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 20px 0;
        border-bottom: 1px solid var(--border-color);
    }

    .cart-item-row:last-child {
        border-bottom: none;
    }

    .cart-item-img {
        width: 70px;
        height: 70px;
        border-radius: 12px;
        object-fit: cover;
    }

    .cart-item-details {
        flex: 1;
    }

    .cart-item-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-main);
    }

    .cart-item-cat {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .cart-item-price {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-muted);
        margin-top: 4px;
    }

    .qty-form {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .qty-input {
        width: 54px;
        padding: 6px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        text-align: center;
        font-weight: 700;
        font-size: 14px;
    }

    .item-subtotal {
        font-size: 16px;
        font-weight: 800;
        color: var(--text-main);
        min-width: 90px;
        text-align: right;
    }

    /* Summary Card */
    .summary-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-color);
    }

    .summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
        font-size: 14px;
        color: var(--text-muted);
    }

    .summary-row.total {
        font-size: 18px;
        font-weight: 800;
        color: var(--text-main);
        padding-top: 14px;
        border-top: 2px dashed var(--border-color);
        margin-top: 14px;
    }

    .checkout-form {
        margin-top: 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--text-main);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-input {
        padding: 10px 14px;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        font-size: 14px;
        transition: border-color 0.2s ease;
    }

    .form-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-light);
    }
</style>
@section('content')

    @if(count($cart) > 0)
        <div class="cart-grid">
            <!-- Left Side: Cart Items List -->
            <div class="card">
                <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 16px;">
                    Cart Items ({{ count($cart) }})
                </h3>

                <div class="cart-items-list">
                    @foreach($cart as $id => $item)
                        <div class="cart-item-row">
                            <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="cart-item-img">
                            
                            <div class="cart-item-details">
                                <h4 class="cart-item-title">{{ $item['name'] }}</h4>
                                <span class="cart-item-cat">{{ $item['category'] }}</span>
                                <div class="cart-item-price">${{ number_format($item['price'], 2) }} each</div>
                            </div>

                            <!-- Quantity Form -->
                            <form action="{{ route('cart.update', $id) }}" method="POST" class="qty-form">
                                @csrf
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="99" class="qty-input">
                                <button type="submit" class="btn btn-secondary btn-sm" title="Update Quantity">
                                    <i class="fa-solid fa-arrows-rotate"></i>
                                </button>
                            </form>

                            <!-- Subtotal -->
                            <div class="item-subtotal">
                                ${{ number_format($item['price'] * $item['quantity'], 2) }}
                            </div>

                            <!-- Remove Form -->
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Remove Item">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Right Side: Order Summary & Checkout Form -->
            <div class="card">
                <h3 class="summary-title">Order Summary</h3>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <strong>${{ number_format($subtotal, 2) }}</strong>
                </div>

                <div class="summary-row">
                    <span>Estimated Tax (5%)</span>
                    <strong>${{ number_format($tax, 2) }}</strong>
                </div>

                <div class="summary-row">
                    <span>Shipping</span>
                    <strong style="color: var(--success);">FREE</strong>
                </div>

                <div class="summary-row total">
                    <span>Total Amount</span>
                    <span style="color: var(--primary);">${{ number_format($total, 2) }}</span>
                </div>

                <!-- Order Now Form -->
                <form action="{{ route('orders.store') }}" method="POST" class="checkout-form">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Customer Name</label>
                        <input type="text" name="customer_name" class="form-input" value="Alex Morgan" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="customer_email" class="form-input" value="alex@example.com" required>
                    </div>

                    <button type="submit" class="btn btn-success" style="width: 100%; padding: 14px; font-size: 16px; margin-top: 8px;">
                        <i class="fa-solid fa-bag-shopping"></i> Order Now
                    </button>
                </form>
            </div>
        </div>
    @else
        <!-- Empty Cart View -->
        <div class="card" style="text-align: center; padding: 64px 24px;">
            <i class="fa-solid fa-cart-shopping" style="font-size: 64px; color: #cbd5e1; margin-bottom: 20px; display: block;"></i>
            <h2 style="font-size: 22px; font-weight: 700; color: var(--text-main); margin-bottom: 8px;">Your Shopping Cart is Empty</h2>
            <p style="color: var(--text-muted); font-size: 15px; margin-bottom: 24px;">Looks like you haven't added any products to your cart yet.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg" style="padding: 12px 28px; font-size: 15px;">
                <i class="fa-solid fa-store"></i> Explore Products
            </a>
        </div>
    @endif

@endsection
