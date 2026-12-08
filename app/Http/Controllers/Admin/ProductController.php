<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();

        return view('admin.products', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.products-create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|max:255|unique:products,sku',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'brand' => 'nullable|string|max:100',
            'gallery' => 'nullable|array|max:4',
            'gallery.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'fits' => 'nullable|string|max:255',
            'quality' => 'nullable|in:Original,Aftermarket',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'name', 'category_id', 'sku',
            'price', 'stock', 'description', 'brand', 'fits', 'quality',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['slug'] = \Illuminate\Support\Str::slug($request->name.'-'.$request->sku);

        if ($request->hasFile('gallery')) {
            $data['gallery'] = array_map(fn ($f) => $f->store('products', 'public'), $request->file('gallery'));
        }

        Product::create($data);

        return redirect()->route('admin.products')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('admin.products-edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|max:255|unique:products,sku,' . $product->id,
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'brand' => 'nullable|string|max:100',
            'gallery' => 'nullable|array|max:4',
            'gallery.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'fits' => 'nullable|string|max:255',
            'quality' => 'nullable|in:Original,Aftermarket',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only([
            'name', 'category_id', 'sku',
            'price', 'stock', 'description', 'brand', 'fits', 'quality',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')->store('products', 'public');
        }

        if ($request->hasFile('gallery')) {
            Storage::disk('public')->delete($product->gallery ?? []);
            $data['gallery'] = array_map(fn ($f) => $f->store('products', 'public'), $request->file('gallery'));
        }

        $product->update($data);

        return redirect()->route('admin.products')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if (\App\Models\OrderItem::where('product_id', $product->id)->exists()) {
            $product->update(['is_active' => false]);

            return redirect()->route('admin.products')
                ->with('success', 'Produk pernah dipesan, jadi dinonaktifkan (tidak dihapus).');
        }
        Storage::disk('public')->delete($product->gallery ?? []);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
