<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $products = Product::with('category')
            ->where('is_active', true)
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($request->category, function ($query, $category) {
                $query->whereHas('category', function ($q) use ($category) {
                    $q->where('slug', $category);
                });
            })
            ->when($request->motor, fn ($q, $m) => $q->where('fits', 'like', "%{$m}%"))
            ->when($request->sort === 'murah', fn ($q) => $q->orderBy('price'))
            ->when($request->sort === 'mahal', fn ($q) => $q->orderByDesc('price'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $motors = Product::where('is_active', true)->pluck('fits')
            ->flatMap(fn ($f) => explode(',', (string) $f))->map(fn ($m) => trim($m))->filter()->unique()->sort();

        return view('home', compact('categories', 'products', 'motors'));
    }
}
