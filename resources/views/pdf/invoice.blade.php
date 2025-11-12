<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 6px;
        }

        th {
            background: #f2f2f2;
        }
    </style>
</head>

<body>

    <h2>Invoice Pesanan #{{ $order->id }}</h2>

    <p><strong>User ID:</strong> {{ $order->user->id }}</p>
    <p><strong>Nama:</strong> {{ $order->user->name }}</p>
    <p><strong>Alamat:</strong> {{ $order->address }}</p>
    <p><strong>No HP:</strong> {{ $order->user->phone ?? '-' }}</p>
    <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
    <p><strong>Cara Bayar:</strong> {{ ucfirst($order->payment_method) }}</p>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td align="center">{{ $item->quantity }}</td>
                <td align="right">Rp {{ number_format($item->price,0,',','.') }}</td>
                <td align="right">Rp {{ number_format($item->price * $item->quantity,0,',','.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h3 style="text-align:right; margin-top:10px;">
        Total: Rp {{ number_format($order->total_price,0,',','.') }}
    </h3>

</body>

</html>