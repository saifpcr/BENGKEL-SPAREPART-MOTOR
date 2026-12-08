@extends('layouts.shop')
@section('content')
<section class="hero mb-4"><h1 class="fw-bold display-6">Sparepart motor, tinggal pilih.</h1><p>Oli, rem, busi, rantai, aki, dan ban untuk motor Anda.</p><a href="#produk" class="btn btn-primary btn-lg">Belanja sekarang</a></section>
<div id="produk" class="d-flex flex-wrap gap-2 mb-3">
<a href="{{ route('home') }}#produk" class="btn btn-sm {{ request('category') ? 'btn-outline-dark' : 'btn-dark' }}">Semua</a>
@foreach($categories as $c)<a href="{{ route('home',['category'=>$c->slug]) }}#produk" class="btn btn-sm {{ request('category')===$c->slug ? 'btn-dark' : 'btn-outline-dark' }}">{{ $c->name }}</a>@endforeach
</div>
<form class="row g-2 mb-4" action="{{ route('home') }}#produk">
<input type="hidden" name="category" value="{{ request('category') }}">
<div class="col-md-3"><select name="motor" class="form-select"><option value="">Semua motor</option>@foreach($motors as $m)<option @selected(request('motor')===$m)>{{ $m }}</option>@endforeach</select></div>
<div class="col-md-4"><input name="search" class="form-control" placeholder="Cari nama atau kode produk" value="{{ request('search') }}"></div>
<div class="col-8 col-md-3"><select name="sort" class="form-select">@foreach([''=>'Terbaru','murah'=>'Harga termurah','mahal'=>'Harga termahal'] as $k=>$v)<option value="{{ $k }}" @selected(request('sort')==$k)>{{ $v }}</option>@endforeach</select></div>
<div class="col-4 col-md-2"><button class="btn btn-primary w-100">Cari</button></div></form>
<div class="row g-3">@forelse($products as $product) @include('products.card') @empty <p class="text-muted">Produk tidak ditemukan.</p> @endforelse</div>
<div class="mt-4">{{ $products->links('pagination::bootstrap-5') }}</div>
@endsection