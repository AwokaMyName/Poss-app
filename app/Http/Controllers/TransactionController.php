<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = Transaction::with('customer', 'user')->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::all();
        $products = Product::all();
        return view('transactions.create', compact('customers', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'payment_method' => 'required|in:cash,credit_card,debit_card,check,transfer',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $subtotal = 0;
        $items = [];

        foreach ($validated['items'] as $item) {
            $product = Product::findOrFail($item['product_id']);
            $lineTotal = $product->price * $item['quantity'];
            $subtotal += $lineTotal;
            
            $items[] = [
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'unit_price' => $product->price,
                'discount_per_item' => 0,
                'line_total' => $lineTotal,
            ];
        }

        $tax = $subtotal * 0.1;
        $discount = 0;
        $total = $subtotal + $tax - $discount;

        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'customer_id' => $validated['customer_id'],
            'transaction_number' => 'TRX-' . strtoupper(\Illuminate\Support\Str::random(12)),
            'payment_method' => $validated['payment_method'],
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total' => $total,
            'amount_paid' => $total,
            'change' => 0,
            'status' => 'completed',
        ]);

        foreach ($items as $item) {
            $transaction->details()->create($item);
            
            // Update stock
            $product = Product::find($item['product_id']);
            $product->decrement('stock', $item['quantity']);
        }

        return redirect()->route('transactions.show', $transaction)->with('success', 'Transaksi berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load('customer', 'user', 'details.product');
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return redirect()->route('transactions.index')->with('error', 'Transaksi tidak bisa diubah');
        }

        $customers = Customer::all();
        $products = Product::all();
        $transaction->load('details');
        
        return view('transactions.edit', compact('transaction', 'customers', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        if ($transaction->status !== 'draft') {
            return redirect()->route('transactions.index')->with('error', 'Transaksi tidak bisa diubah');
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'payment_method' => 'required|in:cash,credit_card,debit_card,check,transfer',
        ]);

        $transaction->update($validated);

        return redirect()->route('transactions.show', $transaction)->with('success', 'Transaksi berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        if ($transaction->status !== 'draft') {
            return redirect()->route('transactions.index')->with('error', 'Transaksi tidak bisa dihapus');
        }

        // Restore stock
        foreach ($transaction->details as $detail) {
            $detail->product->increment('stock', $detail->quantity);
        }

        $transaction->details()->delete();
        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus');
    }
}
