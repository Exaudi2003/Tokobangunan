<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $transaction->id }}</title>
    <style>
        body { font-family: 'Courier New', monospace; font-size: 14px; padding: 40px; color: #000; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 15px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 5px 0; font-size: 13px; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 3px 0; font-size: 13px; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .items-table th { background: #f0f0f0; padding: 8px; text-align: left; border: 1px solid #000; font-size: 13px; }
        .items-table td { padding: 8px; border: 1px solid #000; font-size: 13px; }
        .items-table .text-right { text-align: right; }
        .total-row td { font-weight: bold; font-size: 15px; }
        .footer { text-align: center; margin-top: 40px; font-size: 12px; border-top: 1px solid #ccc; padding-top: 15px; }
        .status-badge { display: inline-block; padding: 3px 10px; border: 1px solid #000; font-size: 12px; }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print flex justify-end gap-2 mb-5">
        <button onclick="window.print()" class="px-4 py-2 rounded-lg text-sm font-bold text-white bg-blue-500 border-none cursor-pointer">Cetak / Print</button>
        <a href="{{ route('transactions.show', $transaction) }}" class="px-4 py-2 rounded-lg text-sm font-bold text-white bg-gray-500 no-underline">Kembali</a>
    </div>

    <div class="header">
        <h1>TOKO BANGUNAN</h1>
        <p>Jl. Contoh No. 123, Kota Anda</p>
        <p>Telp: 0812-3456-7890 | Email: info@tokobangunan.com</p>
    </div>

    <h2 style="text-align:center;margin-bottom:20px;">INVOICE</h2>

    <table class="info-table">
        <tr>
            <td width="120"><strong>No. Invoice</strong></td>
            <td>: INV-{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</td>
            <td width="120"><strong>Tanggal</strong></td>
            <td>: {{ $transaction->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td><strong>Pembeli</strong></td>
            <td>: {{ $transaction->user->name }}</td>
            <td><strong>Status</strong></td>
            <td>: {{ ucfirst($transaction->order_status) }}</td>
        </tr>
        @if($transaction->recipient_name)
        <tr>
            <td><strong>Penerima</strong></td>
            <td>: {{ $transaction->recipient_name }}@if($transaction->recipient_phone) ({{ $transaction->recipient_phone }})@endif</td>
            <td></td>
            <td></td>
        </tr>
        @endif
        @if($transaction->shipping_address)
        <tr>
            <td><strong>Alamat</strong></td>
            <td colspan="3">: {{ $transaction->shipping_address }}</td>
        </tr>
        @endif
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th width="50">No</th>
                <th>Produk</th>
                <th width="100" class="text-right">Harga</th>
                <th width="70" class="text-right">Qty</th>
                <th width="130" class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->details as $i => $detail)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $detail->product->name }}</td>
                    <td class="text-right">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                    <td class="text-right">{{ $detail->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" class="text-right">Total</td>
                <td class="text-right">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    @if($transaction->tracking_number)
        <p><strong>No. Resi:</strong> {{ $transaction->tracking_number }}</p>
    @endif

    <div class="footer">
        <p>Terima kasih telah berbelanja di Toko Bangunan Kami!</p>
        <p>Barang yang sudah dibeli tidak dapat dikembalikan kecuali ada cacat produksi.</p>
    </div>
</body>
</html>
