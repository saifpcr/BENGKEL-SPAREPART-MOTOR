@extends('layouts.shop')
@section('title','Keranjang')
@section('content')
<h2 class="fw-bold">Keranjang</h2>
@if($items->isEmpty())<div class="card p-5 text-center">Keranjang masih kosong.<a href="{{ route('home') }}" class="btn btn-primary mx-auto mt-3">Mulai belanja</a></div>
@else<div class="row g-3"><div class="col-lg-7">@foreach($items as $p)<div class="card p-3 mb-2"><b>{{ $p->name }}</b><div class="d-flex gap-2 align-items-center mt-2">
<form method="POST" action="{{ route('cart.update',$p) }}" class="d-flex gap-2">@csrf @method('PATCH')<input type="number" name="qty" value="{{ $p->qty }}" min="0" max="{{ $p->stock }}" class="form-control form-control-sm" style="width:80px"><button class="btn btn-sm btn-outline-dark">Ubah</button></form>
<span class="ms-auto">Rp {{ number_format($p->price*$p->qty,0,',','.') }}</span></div></div>@endforeach<small class="text-muted">Isi 0 untuk menghapus.</small></div>
<div class="col-lg-5"><div class="card p-4"><h5>Total: Rp {{ number_format($total,0,',','.') }}</h5>
@auth<form method="POST" action="{{ route('checkout') }}">@csrf
<select name="delivery_method" class="form-select my-2"><option value="kirim">Dikirim (+ Rp {{ number_format(config('toko.ongkir'),0,',','.') }})</option><option value="ambil" @selected(old('delivery_method')==='ambil')>Ambil di bengkel</option></select>
<input name="phone" class="form-control" placeholder="Nomor WhatsApp" value="{{ old('phone') }}" required><textarea name="shipping_address" class="form-control my-2" placeholder="Alamat (wajib jika dikirim)">{{ old('shipping_address') }}</textarea>
<select name="payment_method" class="form-select mb-2"><option value="transfer">Transfer bank</option><option value="cod">Bayar di tempat (COD)</option></select><button class="btn btn-primary w-100">Buat pesanan</button></form>
@else<a href="{{ route('login') }}" class="btn btn-primary">Login untuk checkout</a>@endauth</div></div></div>@endif
@endsection