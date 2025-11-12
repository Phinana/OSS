<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // ✅ Halaman keranjang UI (hanya untuk user login)
    public function cartPage()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login untuk melihat keranjang.');
        }

        $items = Cart::with('product')->where('user_id', Auth::id())->get();
        $total = $items->sum(fn($i) => $i->quantity * $i->product->price);

        return view('cart.index', compact('items', 'total'));
    }

    // ✅ Update qty di UI
    public function updateCartItem(Request $request)
    {
        $data = $request->validate([
            'cart_id'  => ['required', 'exists:carts,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $item = Cart::with('product')->find($data['cart_id']);
        if ($item->product->stock < $data['quantity']) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $item->update(['quantity' => $data['quantity']]);
        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    // ✅ Hapus item
    public function removeItem(Request $request)
    {
        $request->validate(['cart_id' => ['required', 'exists:carts,id']]);
        Cart::where('id', $request->cart_id)->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    // ✅ Tombol Checkout UI → halaman checkout
    public function checkout()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login untuk melanjutkan checkout.');
        }

        return redirect()->route('checkout.page');
    }
}
