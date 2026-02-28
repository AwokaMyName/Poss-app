@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-[color:var(--text)]">Dashboard</h1>
            <div class="text-sm text-[color:var(--muted)]">Selamat datang, {{ Auth::user()->name }}</div>
        </div>

        <!-- Minimal Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
            <div class="p-3 bg-white dark:bg-gray-800 rounded border border-gray-100 dark:border-gray-700 text-center">
                <div class="text-xs text-[color:var(--muted)] flex items-center justify-center gap-1">
                    <span>📁</span> Kategori
                </div>
                <div class="text-lg font-semibold text-[color:var(--text)] mt-1">{{ \App\Models\Category::count() }}</div>
            </div>
            <div class="p-3 bg-white dark:bg-gray-800 rounded border border-gray-100 dark:border-gray-700 text-center">
                <div class="text-xs text-[color:var(--muted)] flex items-center justify-center gap-1">
                    <span>📦</span> Produk
                </div>
                <div class="text-lg font-semibold text-[color:var(--text)] mt-1">{{ \App\Models\Product::count() }}</div>
            </div>
            <div class="p-3 bg-white dark:bg-gray-800 rounded border border-gray-100 dark:border-gray-700 text-center">
                <div class="text-xs text-[color:var(--muted)] flex items-center justify-center gap-1">
                    <span>👥</span> Pelanggan
                </div>
                <div class="text-lg font-semibold text-[color:var(--text)] mt-1">{{ \App\Models\Customer::count() }}</div>
            </div>
            <div class="p-3 bg-white dark:bg-gray-800 rounded border border-gray-100 dark:border-gray-700 text-center">
                <div class="text-xs text-[color:var(--muted)] flex items-center justify-center gap-1">
                    <span>💳</span> Transaksi
                </div>
                <div class="text-lg font-semibold text-[color:var(--text)] mt-1">{{ \App\Models\Transaction::count() }}</div>
            </div>
        </div>

        <!-- Quick Links (card grid) -->
        <div class="mb-6">
            <h2 class="text-sm font-medium text-[color:var(--muted)] mb-2">Cepat akses</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <a href="{{ route('categories.index') }}" class="p-4 bg-white dark:bg-gray-800 rounded shadow hover:shadow-md flex items-center gap-2">
                    <span class="text-2xl">📁</span>
                    <span class="font-medium">Kategori</span>
                </a>
                <a href="{{ route('products.index') }}" class="p-4 bg-white dark:bg-gray-800 rounded shadow hover:shadow-md flex items-center gap-2">
                    <span class="text-2xl">📦</span>
                    <span class="font-medium">Produk</span>
                </a>
                <a href="{{ route('customers.index') }}" class="p-4 bg-white dark:bg-gray-800 rounded shadow hover:shadow-md flex items-center gap-2">
                    <span class="text-2xl">👥</span>
                    <span class="font-medium">Pelanggan</span>
                </a>
                <a href="{{ route('transactions.index') }}" class="p-4 bg-white dark:bg-gray-800 rounded shadow hover:shadow-md flex items-center gap-2">
                    <span class="text-2xl">💳</span>
                    <span class="font-medium">Transaksi</span>
                </a>
            </div>
        </div>

        <!-- Recent activity (optional) -->
        {{--
        <div class="bg-white dark:bg-gray-800 rounded border border-gray-100 dark:border-gray-700 p-4 text-sm text-[color:var(--muted)]">
            Belum ada aktivitas terbaru.
        </div>
        --}}
    </div>
</div>
@endsection
