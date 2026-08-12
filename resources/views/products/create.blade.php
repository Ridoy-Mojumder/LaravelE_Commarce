@extends('layouts.app')

@section('title', 'Add Product')
@section('page-header', 'Add Product')

@section('content')
    <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-900">Create New Product</h2>
            <p class="mt-1 text-sm text-slate-500">Add a new product to your catalog.</p>
        </div>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Product Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100"
                           placeholder="e.g. Wireless Headphones" required>
                    @error('name')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category" class="mb-2 block text-sm font-semibold text-slate-700">Category</label>
                    <select id="category" name="category"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100"
                            required>
                        <option value="" disabled {{ old('category') ? '' : 'selected' }}>Select a category</option>
                        <option value="Electronics" {{ old('category') === 'Electronics' ? 'selected' : '' }}>Electronics</option>
                        <option value="Smartphones" {{ old('category') === 'Smartphones' ? 'selected' : '' }}>Smartphones</option>
                        <option value="Laptops" {{ old('category') === 'Laptops' ? 'selected' : '' }}>Laptops</option>
                        <option value="Audio" {{ old('category') === 'Audio' ? 'selected' : '' }}>Audio</option>
                        <option value="Accessories" {{ old('category') === 'Accessories' ? 'selected' : '' }}>Accessories</option>
                        <option value="Home Tech" {{ old('category') === 'Home Tech' ? 'selected' : '' }}>Home Tech</option>
                        <option value="Gaming" {{ old('category') === 'Gaming' ? 'selected' : '' }}>Gaming</option>
                        <option value="Wearables" {{ old('category') === 'Wearables' ? 'selected' : '' }}>Wearables</option>
                    </select>
                    @error('category')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100"
                          placeholder="Describe the product" required>{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 md:grid-cols-3">
                <div>
                    <label for="price" class="mb-2 block text-sm font-semibold text-slate-700">Price</label>
                    <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price') }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100"
                           placeholder="99.99" required>
                    @error('price')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stock" class="mb-2 block text-sm font-semibold text-slate-700">Stock</label>
                    <input id="stock" name="stock" type="number" min="0" value="{{ old('stock', 15) }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100"
                           required>
                    @error('stock')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="badge" class="mb-2 block text-sm font-semibold text-slate-700">Badge</label>
                    <input id="badge" name="badge" type="text" value="{{ old('badge') }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100"
                           placeholder="Hot / New / Sale">
                    @error('badge')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="image" class="mb-2 block text-sm font-semibold text-slate-700">Product Image</label>
                <input id="image" name="image" type="file" accept="image/*"
                       class="block w-full cursor-pointer rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-700"
                       required>
                @error('image')
                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-3">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    <span>Save Product</span>
                </button>
            </div>
        </form>
    </div>
@endsection
