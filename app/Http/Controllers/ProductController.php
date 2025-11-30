<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // =====================================================
    // ADMIN PRODUCT LIST (FILTER CATEGORY + PAGINATION)
    // =====================================================
    public function index(Request $request)
    {
        $category = $request->category;

        $products = Product::when($category, function ($q) use ($category) {
            return $q->where('category', $category);
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        // ambil daftar kategori unik
        $categories = Product::select('category')->distinct()->pluck('category');

        return view('products.index', compact('products', 'categories', 'category'));
    }

    // =====================================================
    // CREATE PRODUCT PAGE
    // =====================================================
    public function create()
    {
        return view('products.create');
    }

    // =====================================================
    // STORE PRODUCT
    // =====================================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'price'    => 'required|integer|min:0',
            'stock'    => 'required|integer|min:0',
            'category' => 'nullable|string|max:255',
            'image'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $productData = $validated;

        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            $productData['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($productData);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    // =====================================================
    // EDIT PRODUCT PAGE
    // =====================================================
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // =====================================================
    // UPDATE PRODUCT
    // =====================================================
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'price'    => 'required|integer|min:0',
            'stock'    => 'required|integer|min:0',
            'category' => 'nullable|string|max:255',
            'image'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $productData = $validated;

        // Jika ada upload gambar baru
        if ($request->hasFile('image')) {

            // hapus file lama jika ada
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            // upload baru
            $productData['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($productData);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    // =====================================================
    // DELETE PRODUCT
    // =====================================================
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    // =====================================================
    // USER DASHBOARD → tampilkan produk ready stok
    // =====================================================
    public function showForUser()
    {
        $products = Product::where('stock', '>', 0)
            ->latest()
            ->get();

        $orderCount = Order::where('user_id', Auth::id())
            ->whereIn('status', ['Pending', 'Processing'])
            ->count();

        return view('dashboard-user', compact('products', 'orderCount'));
    }

    // =====================================================
    // USER MENU (SEARCH + FILTER CATEGORY + SORTING)
    // =====================================================
    public function showMenu(Request $request)
    {
        $categories = Product::select('category')->distinct()->pluck('category');
        $query = Product::query();

        // Search Name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter Category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Sorting
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_asc':  $query->orderBy('price', 'asc'); break;
                case 'price_desc': $query->orderBy('price', 'desc'); break;
                case 'name_asc':   $query->orderBy('name', 'asc'); break;
                case 'name_desc':  $query->orderBy('name', 'desc'); break;
                default: $query->latest();
            }
        } else {
            $query->latest();
        }

        // Pagination
        $products = $query->paginate(8)->withQueryString();

        return view('user.menuUser', compact('products', 'categories'));
    }
}