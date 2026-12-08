<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Category, Order, Payment, Product, User};
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PanelController extends Controller
{
    private function guard(): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
    }

    public function dashboard()
    {
        $this->guard();
        $stats = [
            'Penjualan lunas' => 'Rp '.number_format(Payment::where('payment_status', 'lunas')->whereRelation('order', 'status', '!=', 'batal')->sum('amount'), 0, ',', '.'),
            'Total pesanan' => Order::count(),
            'Bukti perlu dicek' => Payment::where('payment_status', 'menunggu')->count(),
            'Pelanggan' => User::where('role', 'pelanggan')->count(),
        ];
        $low = Product::where('is_active', true)->where('stock', '<=', 5)->orderBy('stock')->get();

        return view('admin.dashboard', compact('stats', 'low'));
    }

    public function categories()
    {
        $this->guard();

        return view('admin.categories', ['categories' => Category::withCount('products')->get()]);
    }

    public function saveCategory(Request $request, ?Category $category = null)
    {
        $this->guard();
        $data = $request->validate(['name' => 'required|string|max:100', 'description' => 'nullable|string|max:255']);
        if ($category?->exists) {
            $category->update($data);
        } else {
            $slug = Str::slug($data['name']);
            if (Category::where('slug', $slug)->exists()) {
                return back()->withErrors('Kategori sudah ada.');
            }
            Category::create($data + ['slug' => $slug]);
        }

        return back()->with('success', 'Kategori disimpan.');
    }

    public function deleteCategory(Category $category)
    {
        $this->guard();
        if ($category->products()->exists()) {
            return back()->withErrors('Kategori masih dipakai produk.');
        }
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }

    public function users()
    {
        $this->guard();

        return view('admin.users', ['users' => User::latest()->paginate(15)]);
    }
}
