@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Edit Pelanggan</h1>

    <form action="{{ route('customers.update', $customer) }}" method="POST" class="bg-white rounded-lg shadow-md p-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Nama Pelanggan</label>
            <input type="text" id="name" name="name" class="w-full px-3 py-2 border border-gray-300 rounded @error('name') border-red-500 @enderror" value="{{ old('name', $customer->name) }}" required>
            @error('name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="email" class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Email</label>
            <input type="email" id="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded @error('email') border-red-500 @enderror" value="{{ old('email', $customer->email) }}">
            @error('email')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="phone" class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Telepon</label>
            <input type="text" id="phone" name="phone" class="w-full px-3 py-2 border border-gray-300 rounded @error('phone') border-red-500 @enderror" value="{{ old('phone', $customer->phone) }}">
            @error('phone')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="address" class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Alamat</label>
            <textarea id="address" name="address" class="w-full px-3 py-2 border border-gray-300 rounded" rows="4">{{ old('address', $customer->address) }}</textarea>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Perbarui</button>
            <a href="{{ route('customers.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Batal</a>
        </div>
    </form>
</div>
@endsection
