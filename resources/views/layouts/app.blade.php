<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'Laravel E-Commerce') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('styles')
</head>
<body class="flex min-h-screen bg-slate-50 text-slate-900 font-['Plus_Jakarta_Sans'] overflow-x-hidden">

    <!-- Sidebar Navigation -->
    <aside class="fixed inset-y-0 left-0 z-100 flex w-64 flex-col bg-slate-900 text-slate-300 shadow-lg">
        <div class="flex items-center gap-3 border-b border-white/10 px-5 py-6">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-linear-to-br from-indigo-600 to-cyan-500 text-lg text-white shadow-md shadow-indigo-600/40">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <span class="bg-linear-to-r from-white to-slate-400 bg-clip-text text-lg font-bold tracking-tight text-transparent">
                Laravel E-Com
            </span>
        </div>

        <ul class="flex flex-col gap-1.5 px-3 py-5">
            <li class="px-3 pt-2 pb-1 text-[11px] font-bold tracking-widest text-slate-500 uppercase">
                Navigation
            </li>

            <li>
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3.5 rounded-xl px-4 py-3 text-sm font-semibold text-slate-400 transition hover:translate-x-1 hover:bg-slate-800 hover:text-white
                          {{ request()->routeIs('dashboard') ? 'bg-linear-to-r! from-indigo-600! to-indigo-500! text-white! shadow-md shadow-indigo-600/35' : '' }}">
                    <i class="fa-solid fa-chart-pie w-5 text-center text-lg"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('products.index') }}"
                   class="flex items-center gap-3.5 rounded-xl px-4 py-3 text-sm font-semibold text-slate-400 transition hover:translate-x-1 hover:bg-slate-800 hover:text-white
                          {{ request()->routeIs('products.*') ? 'bg-linear-to-r! from-indigo-600! to-indigo-500! text-white! shadow-md shadow-indigo-600/35' : '' }}">
                    <i class="fa-solid fa-box-open w-5 text-center text-lg"></i>
                    <span>Products</span>
                </a>
            </li>

            <li>
                <a href="{{ route('cart.index') }}"
                   class="flex items-center gap-3.5 rounded-xl px-4 py-3 text-sm font-semibold text-slate-400 transition hover:translate-x-1 hover:bg-slate-800 hover:text-white
                          {{ request()->routeIs('cart.*') ? 'bg-linear-to-r! from-indigo-600! to-indigo-500! text-white! shadow-md shadow-indigo-600/35' : '' }}">
                    <i class="fa-solid fa-cart-shopping w-5 text-center text-lg"></i>
                    <span>Cart</span>
                    @php
                        $cartItemsCount = array_sum(array_column(session('cart', []), 'quantity'));
                    @endphp
                    @if($cartItemsCount > 0)
                        <span class="ml-auto rounded-full bg-red-500 px-2 py-0.5 text-[11px] font-bold text-white">
                            {{ $cartItemsCount }}
                        </span>
                    @endif
                </a>
            </li>

            <li>
                <a href="{{ route('orders.index') }}"
                   class="flex items-center gap-3.5 rounded-xl px-4 py-3 text-sm font-semibold text-slate-400 transition hover:translate-x-1 hover:bg-slate-800 hover:text-white
                          {{ request()->routeIs('orders.*') ? 'bg-linear-to-r! from-indigo-600! to-indigo-500! text-white! shadow-md shadow-indigo-600/35' : '' }}">
                    <i class="fa-solid fa-receipt w-5 text-center text-lg"></i>
                    <span>Orders</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Wrapper -->
    <div class="ml-64 flex min-h-screen w-[calc(100%-16rem)] flex-1 flex-col">

        <!-- Top Navbar -->
        <header class="sticky top-0 z-90 flex h-17.5 items-center justify-between border-b border-slate-200 bg-white/90 px-8 shadow-xs backdrop-blur-sm">
            <h1 class="text-xl font-bold text-slate-900">@yield('page-header', 'Overview')</h1>

            <div class="flex items-center gap-5">
                <a href="{{ route('cart.index') }}"
                   class="flex items-center gap-2 rounded-full bg-indigo-50 px-4 py-2 text-sm font-bold text-indigo-600 transition hover:-translate-y-px hover:bg-indigo-100">
                    <i class="fa-solid fa-basket-shopping"></i>
                    <span>Cart ({{ $cartItemsCount }})</span>
                </a>

                <div class="flex items-center gap-3 border-l border-slate-200 pl-4">
                    <div class="flex h-9.5 w-9.5 items-center justify-center rounded-full bg-linear-to-br from-indigo-500 to-purple-500 text-sm font-bold text-white">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[13px] font-bold text-slate-900">Admin User</span>
                        <span class="text-[11px] text-slate-500">Store Manager</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Page Content -->
        <main class="flex-1 p-8">
            <!-- Flash Alerts -->
            @if(session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-semibold text-red-800">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @yield('scripts')
</body>
</html>