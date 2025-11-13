<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Store;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\City;


class AdminController extends Controller
{
    // ✅ Dashboard
    public function index()
    {
        $totalOrders   = Order::count();
        $pendingStores = Store::where('status', 'pending')->count();
        $totalProducts = Product::count();
        $totalUsers    = User::count();

        return view('admin.dashboard', compact('totalOrders', 'pendingStores', 'totalProducts', 'totalUsers'));
    }

    //    ✅ Daftar Pesanan
    public function orders()
    {
        $orders = Order::with('user')->latest()->paginate(10);
        return view('admin.orders', compact('orders'));
    }

    public function updateOrder(Request $request, Order $order)
    {
        $request->validate([
            'order_status' => ['required', 'in:processing,shipped,delivered,cancelled'],
        ]);

        $order->update([
            'order_status' => $request->order_status,
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    // ✅ Daftar Toko
    public function stores()
    {
        $stores = Store::with('user')->latest()->paginate(10);
        return view('admin.stores', compact('stores'));
    }

    // ✅ Menyetujui toko → ubah status & ubah role user menjadi "vendor"
    public function approveStore(Store $store)
    {
        $store->update(['status' => 'approved']);

        // ✅ Ubah role user menjadi vendor
        if ($store->user && $store->user->role !== 'vendor') {
            $store->user->update(['role' => 'vendor']);
        }

        return back()->with('success', 'Toko "' . $store->name . '" telah disetujui dan pemiliknya sekarang menjadi vendor.');
    }

    // ✅ Menolak toko
    public function rejectStore(Store $store)
    {
        $store->update(['status' => 'rejected']);
        return back()->with('success', 'Toko "' . $store->name . '" telah ditolak.');
    }

    // ✅ Daftar Produk
    public function products()
    {
        $products = Product::with(['store', 'category'])->latest()->paginate(10);
        return view('admin.products', compact('products'));
    }

    // public function createProduct()
    // {
    //     $cities = City::orderBy('name')->get();
    //     $stores = Store::orderBy('name')->get();
    //     return view('admin.products-create', compact('cities'));
    // }


    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'store_id'    => ['required', 'exists:stores,id'],
            'name'        => ['required', 'string', 'max:150'],
            'price'       => ['required', 'numeric', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
            'location'    => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);


        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);
        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function editProduct(Product $product)
    {
        return view('admin.products-edit', compact('product'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'price'       => ['required', 'numeric', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'store_id'    => ['nullable', 'exists:stores,id'],
            'description' => ['nullable', 'string'],
            'location'    => ['nullable', 'string', 'max:150'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);
        return redirect()->route('admin.products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    // ✅ Update status pembayaran
    public function updatePayment(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => ['required', 'in:pending,paid,failed,refunded,unpaid'],
        ]);

        $order->update([
            'payment_status' => $request->payment_status,
        ]);

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }


    // ✅ KELOLA USER / CUSTOMER
    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $request->validate([
            'role' => ['required', 'in:customer,vendor,admin'],
        ]);

        $user->update(['role' => $request->role]);
        return back()->with('success', 'Peran user diperbarui menjadi ' . $user->role);
    }

    public function deleteUser(User $user)
    {
        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }
}
