<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Cart;
use App\Models\Store;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
// list produk
    public function index(Request $request)
    {
        $q = Product::with(['store', 'category']); //contoh ambil data dengan with

        if ($request->filled('category_id')) {
            $q->where('category_id', $request->category_id);
        }

        if ($request->filled('store_id')) {
            $q->where('store_id', $request->store_id);
        }

        if ($request->filled('search')) {
            $q->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('location')) {
            $q->where('location', $request->location);
        }

        return response()->json($q->orderBy('id', 'desc')->paginate(12)); 
    }

// detail produk
    public function show(Product $product)
    {
        return response()->json($product->load(['store', 'category']));
    }

// tambah produk
    public function store(Request $request)
    {
        $data = $request->validate([
            'store_id'    => ['required', 'exists:stores,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'numeric', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
            'image'       => ['nullable', 'string', 'max:255'],
        ]);

        // ✅ Ambil lokasi toko otomatis
        $store = Store::find($data['store_id']);
        $data['location'] = $store?->location ?? 'Tidak diketahui';

        $product = Product::create($data);
        return response()->json($product, 201);
    }

// perbarui produk
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => ['sometimes', 'exists:categories,id'],
            'name'        => ['sometimes', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'price'       => ['sometimes', 'numeric', 'min:0'],
            'stock'       => ['sometimes', 'integer', 'min:0'],
            'image'       => ['nullable', 'string', 'max:255'],
        ]);

        // ✅ Perbarui lokasi sesuai toko produk
        if ($product->store) {
            $data['location'] = $product->store->location ?? $product->location;
        }

        $product->update($data);
        return response()->json($product);
    }

// hapus produk
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['deleted' => true]);
    }

// dashboard
    public function dashboard(Request $request)
    {
        
        $query = Product::with(['store', 'category']);

        // 🔍 Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // 🏷️ Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 📍 Filter berdasarkan lokasi
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        // Ambil daftar produk
        $products = $query->latest()->paginate(12);

        // Ambil daftar kategori
        $categories = Category::orderBy('name')->get();

        // Ambil daftar lokasi unik
        $locations = Product::select('location')
            ->whereNotNull('location')
            ->distinct()
            ->pluck('location')
            ->sort()
            ->values();

        return view('products.dashboard', compact('products', 'categories', 'locations'));
    }

// detail produk
    public function detail(Product $product)
    {
        return view('products.detail', compact('product'));
    }

// buy button
    public function buy(Product $product)
    {
        if (!auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk menambahkan produk ke keranjang.');
        }

        $userId = auth::id();

        $existing = Cart::where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $newQty = $existing->quantity + 1;
            if ($product->stock < $newQty) {
                return back()->with('error', 'Stok tidak mencukupi!');
            }
            $existing->update(['quantity' => $newQty]);
        } else {
            if ($product->stock < 1) {
                return back()->with('error', 'Stok tidak mencukupi!');
            }

            Cart::create([
                'user_id'    => $userId,
                'product_id' => $product->id,
                'quantity'   => 1,
            ]);
        }

        return redirect()->route('cart.page')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

// halaman vendor
    public function vendorList()
    {
        $storeId = auth::user()->store->id ?? null;
        $products = Product::where('store_id', $storeId)->latest()->get();

        return view('vendor.products.index', compact('products'));
    }

    public function vendorCreate()
    {
        return view('vendor.products.create');
    }

    public function vendorStore(Request $request)
    {
        $user = auth::user();
        $store = $user->store;

        if (!$store) {
            return redirect()->route('store.create.form')
                ->with('error', 'Anda harus memiliki toko terlebih dahulu.');
        }

        $data = $request->validate([
            'name'        => 'required|string|max:150',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data['location'] = $store->location ?? 'Tidak diketahui';
        $data['store_id'] = $store->id;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('vendor.products')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function vendorEdit(Product $product)
    {
        $this->authorizeVendor($product);
        return view('vendor.products.edit', compact('product'));
    }

    public function vendorUpdate(Request $request, Product $product)
    {
        $this->authorizeVendor($product);

        $data = $request->validate([
            'name'        => 'required|string|max:150',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data['location'] = auth::user()->store->location ?? $product->location;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('vendor.products')->with('success', 'Produk berhasil diperbarui!');
    }

    public function vendorDelete(Product $product)
    {
        $this->authorizeVendor($product);
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    private function authorizeVendor(Product $product)
    {
        if ($product->store_id !== auth::user()->store->id) {
            abort(403, 'Anda tidak berhak mengelola produk ini.');
        }
    }
}
