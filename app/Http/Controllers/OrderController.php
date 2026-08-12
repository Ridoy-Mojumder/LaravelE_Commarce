<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty. Please add items before placing an order.');
        }

        foreach ($cart as $item) {
            $product = Product::find($item['id']);

            if (!$product) {
                return redirect()->route('cart.index')->with('error', 'One or more products are no longer available.');
            }

            if ($product->stock < $item['quantity']) {
                return redirect()->route('cart.index')->with('error', "Only {$product->stock} units of {$product->name} are available in stock.");
            }
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $totalAmount = $subtotal + ($subtotal * 0.05);

        $orderNumber = 'ORD-' . strtoupper(Str::random(8));

        $order = Order::create([
            'order_number' => $orderNumber,
            'customer_name' => $request->input('customer_name', 'Customer User'),
            'customer_email' => $request->input('customer_email', 'customer@example.com'),
            'total_amount' => $totalAmount,
            'status' => 'Completed',
        ]);

        foreach ($cart as $item) {
            $product = Product::find($item['id']);

            if ($product) {
                $product->stock = max(0, $product->stock - $item['quantity']);
                $product->save();
            }

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'product_name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);
        }

        session()->forget('cart');

        return redirect()->route('orders.index')->with('success', "Order #{$orderNumber} placed successfully! Thank you for your purchase.");
    }
}
