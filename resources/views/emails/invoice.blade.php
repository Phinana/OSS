@component('mail::message')
# 🧾 Invoice Pesanan #{{ $order->id }}

Halo **{{ $order->user->name }}**,

Terima kasih telah berbelanja di **OSS Kesehatan** 🛍️
Berikut rincian pesanan Anda:

---

@component('mail::table')
| Produk | Jumlah | Harga Satuan | Subtotal |
|:-------|:-------:|--------------:|----------:|
@foreach($order->items as $item)
| {{ $item->product->name }} | {{ $item->quantity }} | Rp {{ number_format($item->price, 0, ',', '.') }} | Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }} |
@endforeach
@endcomponent

**Total Pembayaran:** Rp {{ number_format($order->total_price, 0, ',', '.') }}

**Metode Pembayaran:** {{ ucfirst($order->payment_method) }}
**Status Pembayaran:** {{ strtoupper($order->payment_status) }}
**Status Pesanan:** {{ strtoupper($order->order_status) }}

---

> Lampiran PDF berisi invoice resmi transaksi Anda.
> Simpan invoice ini sebagai bukti pembelian.

Terima kasih,
**OSS Kesehatan Team**
@endcomponent