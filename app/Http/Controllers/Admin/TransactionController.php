<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Notifications\OrderStatusUpdated;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('user', 'details.product');

        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        $transactions = $query->latest()->paginate(20)->withQueryString();
        return view('admin.transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('details.product', 'user');
        return view('admin.transactions.show', compact('transaction'));
    }

    public function updateStatus(Request $request, Transaction $transaction)
    {
        $request->validate([
            'order_status' => 'required|in:pending,processed,shipped,delivered,completed,cancelled',
            'tracking_number' => 'nullable|string|max:255',
        ]);

        $oldStatus = $transaction->order_status;

        $transaction->update([
            'order_status' => $request->order_status,
            'tracking_number' => $request->tracking_number,
        ]);

        if ($oldStatus !== $request->order_status) {
            $transaction->user->notify(new OrderStatusUpdated($transaction, $oldStatus, $request->order_status));
        }

        return redirect()->route('admin.transactions.show', $transaction)
            ->with('success', 'Status pesanan berhasil diupdate');
    }

    public function confirmPayment(Transaction $transaction)
    {
        if (!$transaction->payment_proof) {
            return back()->with('error', 'Belum ada bukti pembayaran');
        }

        $transaction->update([
            'paid_at' => now(),
            'status' => 'success',
        ]);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi');
    }
}
