@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Detail Produk</h1>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <h2 class="text-gray-600 font-bold">Nama</h2>
                <p class="text-lg">{{ $product->name }}</p>
            </div>
            <div>
                <h2 class="text-gray-600 font-bold">SKU</h2>
                <p class="text-lg">{{ $product->sku }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <h2 class="text-gray-600 font-bold">Kategori</h2>
                <p class="text-lg">{{ $product->category->name }}</p>
            </div>
            <div>
                <h2 class="text-gray-600 font-bold">Harga</h2>
                <p class="text-lg">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="mb-4">
            <h2 class="text-gray-600 font-bold">Stok</h2>
            <p class="text-lg">{{ $product->stock }} unit</p>
        </div>

        <div class="mb-4">
            <h2 class="text-gray-600 font-bold">Deskripsi</h2>
            <p class="text-lg">{{ $product->description ?? '-' }}</p>
        </div>

        <div class="flex space-x-2">
            <a href="{{ route('products.edit', $product) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded inline-flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block me-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16.5 3.5a2.1 2.1 0 113 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>Edit</a>
            <a href="{{ route('products.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Kembali</a>
        </div>
    </div>
</div>
@endsection
