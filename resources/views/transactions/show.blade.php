@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Detail Transaksi</h1>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <h2 class="text-gray-600 font-bold">Pelanggan</h2>
                <p class="text-lg">{{ $transaction->customer->name }}</p>
            </div>
            <div>
                <h2 class="text-gray-600 font-bold">Kasir</h2>
                <p class="text-lg">{{ $transaction->user->name }}</p>
            </div>
            <div>
                <h2 class="text-gray-600 font-bold">Metode Pembayaran</h2>
                <p class="text-lg capitalize">{{ $transaction->payment_method }}</p>
            </div>
            <div>
                <h2 class="text-gray-600 font-bold">Status</h2>
                <p class="text-lg"><span class="px-2 py-1 bg-green-200 text-green-800 rounded text-xs capitalize">{{ $transaction->status }}</span></p>
            </div>
        </div>

        <div class="mb-6">
            <h2 class="text-xl font-bold mb-4">Detail Produk</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase bg-gray-700 text-white">
                        <tr>
                            <th class="px-6 py-3">Produk</th>
                            <th class="px-6 py-3">Harga</th>
                            <th class="px-6 py-3">Jumlah</th>
                            <th class="px-6 py-3">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaction->details as $detail)
                            <tr class="border-b">
                                <td class="px-6 py-4">{{ $detail->product->name }}</td>
                                <td class="px-6 py-4">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">{{ $detail->quantity }}</td>
                                <td class="px-6 py-4 font-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">Tidak ada detail</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="text-right mb-6 text-2xl font-bold">
            Total: Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
        </div>

        <div class="flex space-x-2">
            <a href="{{ route('transactions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Kembali</a>
        </div>
    </div>
</div>
@endsection
