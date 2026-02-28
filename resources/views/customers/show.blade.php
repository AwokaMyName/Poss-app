@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Detail Pelanggan</h1>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="mb-4">
            <h2 class="text-gray-600 font-bold">Nama</h2>
            <p class="text-lg">{{ $customer->name }}</p>
        </div>

        <div class="mb-4">
            <h2 class="text-gray-600 font-bold">Email</h2>
            <p class="text-lg">{{ $customer->email ?? '-' }}</p>
        </div>

        <div class="mb-4">
            <h2 class="text-gray-600 font-bold">Telepon</h2>
            <p class="text-lg">{{ $customer->phone ?? '-' }}</p>
        </div>

        <div class="mb-4">
            <h2 class="text-gray-600 font-bold">Alamat</h2>
            <p class="text-lg">{{ $customer->address ?? '-' }}</p>
        </div>

        <div class="mb-4">
            <h2 class="text-gray-600 font-bold">Jumlah Transaksi</h2>
            <p class="text-lg">{{ $customer->transactions()->count() }}</p>
        </div>

        <div class="flex space-x-2">
            <a href="{{ route('customers.edit', $customer) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded inline-flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block me-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16.5 3.5a2.1 2.1 0 113 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>Edit</a>
            <a href="{{ route('customers.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Kembali</a>
        </div>
    </div>
</div>
@endsection
