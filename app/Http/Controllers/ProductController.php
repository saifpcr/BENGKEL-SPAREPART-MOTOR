<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function show($slug)
    {
        $product = Product::with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $related = Product::with('category')->where('is_active', true)
            ->where('category_id', $product->category_id)->whereKeyNot($product->id)->take(4)->get();

        return view('products.show', compact('product', 'related'));
    }

    public function review(\Illuminate\Http\Request $request, Product $product)
    {
        $bought = \App\Models\Order::where('user_id', auth()->id())->where('status', 'selesai')
            ->whereRelation('items', 'product_id', $product->id)->exists();
        abort_unless($bought, 403, 'Ulasan hanya untuk pembeli dengan pesanan selesai.');
        $data = $request->validate(['rating' => 'required|integer|between:1,5', 'comment' => 'nullable|string|max:500']);
        $product->reviews()->updateOrCreate(['user_id' => auth()->id()], $data);

        return back()->with('success', 'Terima kasih atas ulasannya.');
    }
}
