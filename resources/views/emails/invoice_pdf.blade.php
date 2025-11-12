<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #333;
            font-size: 13px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #2c3e50;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table th,
        .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .table th {
            background-color: #f3f4f6;
        }

        .summary {
            margin-top: 20px;
            text-align: right;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>🧾 INVOICE PESANAN #{{ $order->id }}</h1>
        <p>OSS Kesehatan</p>
        <small>{{ now()->format('d M Y, H:i') }}</small>
    </div>

    <p><strong>Pelanggan:</strong> {{ $order->user->name }}</p>
    <p><strong>Alamat Pengiriman:</strong> {{ $order->address }}</p>
    <p><strong>Metode Pembayaran:</strong> {{ ucfirst($order->payment_method) }}</p>

    <table class="table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <p><strong>Total:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
        <p><strong>Status Pembayaran:</strong> {{ strtoupper($order->payment_status) }}</p>
        <p><strong>Status Pesanan:</strong> {{ strtoupper($order->order_status) }}</p>
    </div>

    <div class="footer">
        <p>Terima kasih telah berbelanja di OSS Kesehatan</p>
        <p>Invoice ini dihasilkan secara otomatis dan sah tanpa tanda tangan.</p>
    </div>
</body>

</html>