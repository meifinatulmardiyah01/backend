<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('user');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        return $query->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'total' => 'required|numeric',
            'payment_method' => 'required|in:cash,card,e-wallet',
            'items' => 'required|array',
            'status' => 'in:completed,held,cancelled',
        ]);

        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'total' => $request->total,
            'payment_method' => $request->payment_method,
            'status' => $request->status ?? 'completed',
            'items' => $request->items,
        ]);

        // Update stock if completed
        if ($transaction->status === 'completed') {
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                if ($product) {
                    $product->decrement('stock', $item['quantity']);
                }
            }
        }

        return $transaction;
    }

    public function show(Transaction $transaction)
    {
        return $transaction->load('user');
    }

    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'status' => 'required|in:completed,held,cancelled',
        ]);

        $transaction->update($request->only('status'));
        return $transaction;
    }

    public function held()
    {
        return Transaction::where('status', 'held')->with('user')->get();
    }

    public function recall(Request $request, Transaction $transaction)
    {
        if ($transaction->status !== 'held') {
            return response()->json(['message' => 'Transaction not held'], 400);
        }

        $transaction->update(['status' => 'completed']);

        // Update stock
        foreach ($transaction->items as $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                $product->decrement('stock', $item['quantity']);
            }
        }

        return $transaction;
    }
}