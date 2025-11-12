<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\EmailLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderInvoiceMail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
// halaman checkout
    public function checkoutPage()
    {
        $userId = auth::id();
        $items = Cart::with('product.store')->where('user_id', $userId)->get();

        if ($items->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'Keranjang Anda masih kosong.');
        }

        $total = $items->sum(fn($i) => $i->quantity * $i->product->price);

        return view('checkout.index', compact('items', 'total'));
    }

    /**
     * Proses checkout dan pembuatan pesanan baru dari keranjang pengguna.
     *
     * Prosedur ini akan:
     * - Mengecek metode pembayaran (prepaid atau postpaid)
     * - Memastikan pelanggan dan toko berada di kota yang sama (jika postpaid)
     * - Membuat data pesanan di tabel `orders` dan `order_items`
     * - Menghapus data keranjang pengguna setelah berhasil checkout
     * - Mengirim email invoice ke pelanggan dengan file PDF
     *
     * @param  \Illuminate\Http\Request  $request   Data permintaan checkout dari user
     * @return \Illuminate\Http\RedirectResponse    Redirect ke halaman riwayat pesanan setelah sukses
     *
     * @throws \Exception  Jika proses transaksi gagal atau data tidak valid
     */
    
// proses checkout
    public function checkout(Request $request)
    {
        $request->validate([
            'payment_method' => ['required', 'in:prepaid,postpaid'],
            'address'        => ['required', 'string', 'max:255'],
        ]);

        $user = auth::user();
        $items = Cart::with('product.store')->where('user_id', $user->id)->get();

        if ($items->isEmpty()) {
            return back()->with('error', 'Keranjang kosong, tidak bisa checkout.');
        }

        // Validasi metode pembayaran postpaid (COD)
        if ($request->payment_method === 'postpaid') {
            $userCity = strtolower($user->location ?? '');
            $invalid = $items->contains(function ($item) use ($userCity) {
                $storeCity = strtolower($item->product->store->location ?? '');
                return $storeCity !== $userCity;
            });

            if ($invalid) {
                return back()->with('error', 'Metode COD hanya tersedia bagi pelanggan yang berada di kota yang sama dengan toko.');
            }
        }

        // Simpan order dan item di dalam transaksi
        try {
            $order = DB::transaction(function () use ($user, $items, $request) { //DB transaction
                $total = $items->sum(fn($i) => $i->quantity * $i->product->price);

                // Buat order baru
                $order = Order::create([
                    'user_id'        => $user->id,
                    'total_price'    => $total,
                    'payment_method' => $request->payment_method,
                    'address'        => $request->address,
                    'payment_status' => $request->payment_method === 'prepaid' ? 'pending' : 'unpaid',
                    'order_status'   => 'processing',
                ]);

                // Simpan setiap item dan kurangi stok
                foreach ($items as $item) {
                    if ($item->product->stock < $item->quantity) {
                        throw new \Exception('Stok produk "' . $item->product->name . '" tidak mencukupi.');
                    }

                    OrderItem::create([
                        'order_id'   => $order->id,
                        'product_id' => $item->product_id,
                        'quantity'   => $item->quantity,
                        'price'      => $item->product->price,
                    ]);

                    // Kurangi stok produk
                    $item->product->decrement('stock', $item->quantity);
                }

                // Hapus keranjang user
                Cart::where('user_id', $user->id)->delete();

                return $order;
            });
        } catch (\Exception $e) {
            Log::error('Gagal membuat pesanan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan.');
        }

        // Kirim Email Invoice
        try {
            $order->load(['items.product', 'user']);

            // Generate PDF
            $pdf = Pdf::loadView('emails.invoice_pdf', ['order' => $order])->output();

            // Kirim email ke user
            Mail::to($order->user->email)->send(new OrderInvoiceMail($order, $pdf));

            // Simpan log email (sesuai struktur yang kamu miliki)
            EmailLog::create([
                'user_id'  => $order->user->id,
                'order_id' => $order->id,
                'email'    => $order->user->email,
                'sent_at'  => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email invoice: ' . $e->getMessage());
            // jangan gagalkan proses order hanya karena email gagal
        }

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dibuat! Invoice telah dikirim ke email Anda.');
    }

// tampilkan semua pesanan
    public function index()
    {
        $orders = Order::where('user_id', auth::id())->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

// tampilkan detail pesanan
    public function show(Order $order)
    {
        if ($order->user_id !== auth::id() && auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $order->load('items.product');
        return view('orders.detail', compact('order'));
    }

// update status pesanan
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'order_status'   => ['nullable', 'in:processing,shipped,delivered,cancelled'],
            'payment_status' => ['nullable', 'in:pending,paid,unpaid,failed'],
        ]);

        $order->update($request->only(['order_status', 'payment_status']));

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

// batalkan pesanan
    public function cancel(Order $order)
    {
        if ($order->user_id !== auth::id()) {
            abort(403, 'Anda tidak berhak membatalkan pesanan ini.');
        }

        if ($order->order_status !== 'processing') {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan karena sudah diproses.');
        }

        $order->update(['order_status' => 'cancelled']);

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
