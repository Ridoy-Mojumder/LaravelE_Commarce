<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total_amount');
        
        $cart = session()->get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));

        $recentOrders = Order::with('items')->latest()->take(5)->get();
        $featuredProducts = Product::latest()->take(3)->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'cartCount',
            'recentOrders',
            'featuredProducts'
        ));
    }
}
