@extends('layouts.shop')
@section('title','Tentang & Kebijakan')
@section('content')
<div class="card p-4 mb-3"><h2>Tentang Kami</h2><p>Bengkel Sparepart menyediakan suku cadang motor.</p><p>{{ config('toko.alamat') }}<br>{{ config('toko.jam') }}<br>{{ config('toko.telepon') }}</p>
<iframe class="w-100 rounded-4 border-0" height="300" loading="lazy" src="https://maps.google.com/maps?q={{ urlencode(config('toko.alamat')) }}&output=embed"></iframe></div>
<div class="card p-4"><h4>Pengiriman</h4><p>Pesanan bisa dikirim dengan tarif rata atau diambil di bengkel.</p><h4>Garansi & Retur</h4><p>Hubungi kami jika barang rusak atau tidak sesuai pesanan. Simpan invoice dan kemasan.</p><h4>Privasi</h4><p>Nama, email, nomor telepon, alamat, dan bukti bayar dipakai untuk memproses pesanan.</p></div>
@endsection