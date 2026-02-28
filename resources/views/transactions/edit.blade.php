@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Edit Transaksi</h1>

    <form action="{{ route('transactions.update', $transaction) }}" method="POST" class="bg-white rounded-lg shadow-md p-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="customer_id" class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Pelanggan</label>
            <select id="customer_id" name="customer_id" class="w-full px-3 py-2 border border-gray-300 rounded @error('customer_id') border-red-500 @enderror" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" {{ old('customer_id', $transaction->customer_id) == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                @endforeach
            </select>
            @error('customer_id')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="payment_method" class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Metode Pembayaran</label>
            <select id="payment_method" name="payment_method" class="w-full px-3 py-2 border border-gray-300 rounded @error('payment_method') border-red-500 @enderror" required>
                <option value="">-- Pilih Metode --</option>
                <option value="cash" {{ old('payment_method', $transaction->payment_method) == 'cash' ? 'selected' : '' }}>Tunai</option>
                <option value="card" {{ old('payment_method', $transaction->payment_method) == 'card' ? 'selected' : '' }}>Kartu Kredit</option>
                <option value="transfer" {{ old('payment_method', $transaction->payment_method) == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
            </select>
            @error('payment_method')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Perbarui</button>
            <a href="{{ route('transactions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Batal</a>
        </div>
    </form>
</div>
@endsection
