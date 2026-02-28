@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Edit Produk</h1>

    <form action="{{ route('products.update', $product) }}" method="POST" class="bg-white rounded-lg shadow-md p-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="category_id" class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Kategori</label>
            <select id="category_id" name="category_id" class="w-full px-3 py-2 border border-gray-300 rounded @error('category_id') border-red-500 @enderror">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Nama Produk</label>
            <input type="text" id="name" name="name" class="w-full px-3 py-2 border border-gray-300 rounded @error('name') border-red-500 @enderror" value="{{ old('name', $product->name) }}">
            @error('name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="sku" class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">SKU</label>
            <input type="text" id="sku" name="sku" class="w-full px-3 py-2 border border-gray-300 rounded @error('sku') border-red-500 @enderror" value="{{ old('sku', $product->sku) }}">
            @error('sku')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label for="price" class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Harga</label>
                <input type="number" id="price" name="price" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded @error('price') border-red-500 @enderror" value="{{ old('price', $product->price) }}">
                @error('price')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="stock" class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Stok</label>
                <input type="number" id="stock" name="stock" class="w-full px-3 py-2 border border-gray-300 rounded @error('stock') border-red-500 @enderror" value="{{ old('stock', $product->stock) }}">
                @error('stock')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="description" class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Deskripsi</label>
            <textarea id="description" name="description" class="w-full px-3 py-2 border border-gray-300 rounded" rows="4">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Perbarui</button>
            <a href="{{ route('products.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Batal</a>
        </div>
    </form>
</div>
@endsection
