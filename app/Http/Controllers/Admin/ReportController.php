<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function exportCsv(Request $request)
    {
        $query = Transaction::with('user', 'details.product');

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        $filename = 'laporan-transaksi-' . now()->format('Y-m-d') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputs($output, "\xEF\xBB\xBF");

        fputcsv($output, [
            'ID', 'Pembeli', 'Email', 'Tanggal', 'Total',
            'Status Pesanan', 'Alamat', 'No. Resi', 'Produk'
        ]);

        $query->latest()->chunk(200, function ($transactions) use ($output) {
            foreach ($transactions as $t) {
                $products = $t->details->map(function ($d) {
                    return $d->product->name . ' x' . $d->quantity;
                })->implode(', ');

                fputcsv($output, [
                    $t->id,
                    $t->user->name,
                    $t->user->email,
                    $t->created_at->format('d/m/Y H:i'),
                    number_format($t->total, 0, ',', '.'),
                    $t->order_status,
                    $t->shipping_address,
                    $t->tracking_number ?? '-',
                    $products,
                ]);
            }
        });

        fclose($output);
        exit;
    }

    public function index()
    {
        return view('admin.reports.index');
    }
}
