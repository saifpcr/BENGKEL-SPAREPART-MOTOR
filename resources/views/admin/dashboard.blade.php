@extends('layouts.shop')
@section('title','Dashboard Admin')
@section('content')
<h2 class="fw-bold">Dashboard Admin</h2>
<div class="row g-3 mb-3">@foreach($stats as $k=>$v)<div class="col-6 col-lg-3"><div class="card p-3 h-100"><small class="text-muted">{{ $k }}</small><div class="fs-4 fw-bold">{{ $v }}</div></div></div>@endforeach</div>
<div class="d-flex flex-wrap gap-2 mb-3">@foreach(['admin.products'=>'Produk','admin.categories'=>'Kategori','admin.orders'=>'Pesanan','admin.users'=>'Pengguna'] as $r=>$l)<a class="btn btn-primary" href="{{ route($r) }}">Kelola {{ $l }}</a>@endforeach</div>
<div class="card p-3"><h5>Stok menipis</h5>@forelse($low as $p)<a href="{{ route('admin.products.edit',$p) }}">{{ $p->name }} (sisa {{ $p->stock }})</a>@empty<span class="text-muted">Semua stok aman.</span>@endforelse</div>
@endsection