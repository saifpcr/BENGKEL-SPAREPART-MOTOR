<?php

namespace App\Http\Controllers;

use App\Models\{Order, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ShopController extends Controller
{
    public function cart()
    {
        $cart = session('cart', []);
        $items = Product::where('is_active', true)->whereIn('id', array_keys($cart))->get()
            ->each(fn ($p) => $p->qty = $cart[$p->id]);

        return view('cart', ['items' => $items, 'total' => $items->sum(fn ($p) => $p->price * $p->qty)]);
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate(['qty' => 'nullable|integer|min:1']);
        abort_unless($product->is_active, 404);
        $qty = session("cart.{$product->id}", 0) + ($data['qty'] ?? 1);
        if ($qty > $product->stock) {
            return back()->withErrors("Stok {$product->name} tidak cukup.");
        }
        session(["cart.{$product->id}" => $qty]);

        return back()->with('success', 'Ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product)
    {
        $qty = (int) $request->validate(['qty' => "required|integer|min:0|max:{$product->stock}"])['qty'];
        $qty ? session(["cart.{$product->id}" => $qty]) : session()->forget("cart.{$product->id}");

        return back();
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'delivery_method' => 'required|in:kirim,ambil',
            'phone' => ['required', 'regex:/^[0-9+ -]{9,18}$/'],
            'shipping_address' => 'required_if:delivery_method,kirim|nullable|string|max:500',
            'payment_method' => 'required|in:transfer,cod',
        ]);
        $cart = session('cart', []);
        if (! $cart) {
            return back()->withErrors('Keranjang kosong.');
        }

        DB::transaction(function () use ($cart, $data) {
            $order = Order::create($data + [
                'user_id' => auth()->id(),
                'order_number' => 'BS-'.strtoupper(Str::random(8)),
                'total_price' => 0,
                'status' => 'pending',
            ]);
            $total = 0;
            foreach ($cart as $id => $qty) {
                $p = Product::lockForUpdate()->find($id);
                if (! $p || ! $p->is_active || $p->stock < $qty) {
                    throw ValidationException::withMessages(['cart' => 'Ada produk yang stoknya tidak cukup. Periksa keranjang.']);
                }
                $p->decrement('stock', $qty);
                $order->items()->create(['product_id' => $id, 'quantity' => $qty, 'price' => $p->price, 'subtotal' => $p->price * $qty]);
                $total += $p->price * $qty;
            }
            $total += $data['delivery_method'] === 'kirim' ? config('toko.ongkir') : 0;
            $order->update(['total_price' => $total]);
            $order->payments()->create(['payment_method' => $data['payment_method'], 'amount' => $total]);
        });
        session()->forget('cart');

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat.');
    }

    public function orders(Request $request)
    {
        $admin = $request->routeIs('admin.*');
        abort_if($admin && auth()->user()->role !== 'admin', 403);
        $orders = Order::with('items.product', 'user', 'payments')
            ->when(! $admin, fn ($q) => $q->where('user_id', auth()->id()))
            ->latest()->paginate(10);

        return view('orders', compact('orders', 'admin'));
    }

    public function status(Request $request, Order $order)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        $status = $request->validate(['status' => 'required|in:diproses,dikirim,selesai,batal'])['status'];

        DB::transaction(function () use ($order, $status) {
            $order = Order::lockForUpdate()->find($order->id);
            if (in_array($order->status, ['selesai', 'batal'])) {
                return;
            }
            if ($status === 'batal') {
                foreach ($order->items as $item) {
                    $item->product?->increment('stock', $item->quantity);
                }
            }
            $order->update(['status' => $status]);
        });

        return back()->with('success', 'Status diperbarui.');
    }

    private function own(Order $order): void
    {
        abort_unless($order->user_id === auth()->id() || auth()->user()->role === 'admin', 403);
    }

    public function invoice(Order $order)
    {
        $this->own($order);

        return view('invoice', compact('order'));
    }

    public function upload(Request $request, Order $order)
    {
        $this->own($order);
        $request->validate(['proof' => 'required|image|max:2048']);
        $payment = $order->payments()->firstOrFail();
        abort_if($order->status === 'batal' || $payment->payment_status === 'lunas', 403);
        $payment->update(['proof_of_payment' => $request->file('proof')->store('proofs', 'local'), 'payment_status' => 'menunggu']);

        return back()->with('success', 'Bukti terkirim, menunggu verifikasi.');
    }

    public function proof(Order $order)
    {
        $this->own($order);
        $path = $order->payments()->firstOrFail()->proof_of_payment;
        abort_unless($path, 404);

        return \Illuminate\Support\Facades\Storage::disk('local')->response($path);
    }

    public function verify(Request $request, Order $order)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        $status = $request->validate(['payment_status' => 'required|in:lunas,ditolak'])['payment_status'];
        $order->payments()->firstOrFail()->update(['payment_status' => $status, 'paid_at' => $status === 'lunas' ? now() : null]);

        return back()->with('success', 'Pembayaran diperbarui.');
    }
}
