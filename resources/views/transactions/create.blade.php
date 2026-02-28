@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Transaksi Baru</h1>

    <form action="{{ route('transactions.store') }}" method="POST" class="bg-white rounded-lg shadow-md p-6">
        @csrf

        <div class="mb-4">
            <label for="customer_id" class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Pelanggan</label>
            <select id="customer_id" name="customer_id" class="w-full px-3 py-2 border border-gray-300 rounded @error('customer_id') border-red-500 @enderror" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                @endforeach
            </select>
            @error('customer_id')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-6">
            <h2 class="text-xl font-bold mb-4">Detail Produk</h2>
            <div id="items-container">
                <div class="item-row mb-4 p-4 border border-gray-300 rounded">
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Produk</label>
                            <select name="items[0][product_id]" class="w-full px-3 py-2 border border-gray-300 rounded product-select" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->price }}">{{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Jumlah</label>
                            <input type="number" name="items[0][quantity]" class="w-full px-3 py-2 border border-gray-300 rounded quantity-input" min="1" required>
                        </div>
                        <div class="flex items-end flex-col gap-2">
                            <button type="button" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-2 py-1 rounded move-up inline-flex items-center gap-1" title="Pindah ke atas"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block me-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V6"/><path d="M5 12l7-7 7 7"/></svg></button>
                            <button type="button" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-2 py-1 rounded move-down inline-flex items-center gap-1" title="Pindah ke bawah"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block me-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v13"/><path d="M19 12l-7 7-7-7"/></svg></button>
                            <button type="button" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded remove-item inline-flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block me-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>Hapus</button>
                        </div>
                    </div>
                </div> 
            </div>
            <button type="button" id="add-item" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">+ Tambah Produk</button>
        </div>

        <div class="mb-4">
            <label for="payment_method" class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Metode Pembayaran</label>
            <select id="payment_method" name="payment_method" class="w-full px-3 py-2 border border-gray-300 rounded @error('payment_method') border-red-500 @enderror" required>
                <option value="">-- Pilih Metode --</option>
                <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Tunai</option>
                <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Kartu Kredit</option>
                <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
            </select>
            @error('payment_method')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">Simpan Transaksi</button>
            <a href="{{ route('transactions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Batal</a>
        </div>
    </form>
</div>

<script>
let itemCount = 1;

document.getElementById('add-item').addEventListener('click', function() {
    const container = document.getElementById('items-container');
    const newItem = document.createElement('div');
    newItem.className = 'item-row mb-4 p-4 border border-gray-300 rounded';
    newItem.innerHTML = `
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Produk</label>
                <select name="items[${itemCount}][product_id]" class="w-full px-3 py-2 border border-gray-300 rounded product-select" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->price }}">{{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2 dark:text-[color:var(--muted)]">Jumlah</label>
                <input type="number" name="items[${itemCount}][quantity]" class="w-full px-3 py-2 border border-gray-300 rounded quantity-input" min="1" required>
            </div>
            <div class="flex items-end">
                <button type="button" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded remove-item inline-flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block me-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>Hapus</button>
            </div>
        </div>
    `;
    container.appendChild(newItem);
    itemCount++;
    attachRemoveListener();
});

// Delegate clicks inside items container to handle remove/move actions and avoid duplicate listeners
document.getElementById('items-container').addEventListener('click', function(e) {
    const btn = e.target.closest('button');
    if (!btn) return;
    const row = btn.closest('.item-row');
    if (!row) return;

    if (btn.classList.contains('remove-item')) {
        e.preventDefault();
        row.remove();
        reindexRows();
    }

    if (btn.classList.contains('move-up')) {
        e.preventDefault();
        const prev = row.previousElementSibling;
        if (prev) row.parentNode.insertBefore(row, prev);
        reindexRows();
    }

    if (btn.classList.contains('move-down')) {
        e.preventDefault();
        const next = row.nextElementSibling;
        if (next) row.parentNode.insertBefore(next, row);
        reindexRows();
    }
});

function reindexRows() {
    document.querySelectorAll('.item-row').forEach((row, index) => {
        const select = row.querySelector('select[name$="[product_id]"]');
        if (select) select.name = `items[${index}][product_id]`;
        const input = row.querySelector('input[name$="[quantity]"]');
        if (input) input.name = `items[${index}][quantity]`;
    });
}

// Ensure initial indexes are correct
reindexRows();
</script>
@endsection
