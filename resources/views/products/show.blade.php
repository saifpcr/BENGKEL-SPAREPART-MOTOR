@extends('layouts.shop')
@section('title',$product->name)
@section('content')
<a href="{{ route('home') }}#produk">&larr; Kembali</a>
<div class="card p-4 my-3"><div class="row g-4"><div class="col-md-5"><img src="{{ $product->image_url }}" class="img-fluid rounded-4" alt="{{ $product->name }}"></div>
<div class="col-md-7"><span class="badge bg-secondary">{{ $product->category->name ?? '-' }}</span><h1 class="fw-bold h2 mt-2">{{ $product->name }}</h1>
<p class="text-muted">SKU {{ $product->sku }} &middot; Stok {{ $product->stock }}</p><h2 style="color:#ea580c">Rp {{ number_format($product->price,0,',','.') }}</h2><p>{{ $product->description }}</p>
<table class="table table-sm"><tr><th>Merek</th><td>{{ $product->brand ?: '-' }}</td></tr><tr><th>Kualitas</th><td>{{ $product->quality ?: '-' }}</td></tr><tr><th>Cocok untuk</th><td>{{ $product->fits ?: 'Tanyakan ke admin' }}</td></tr></table>
@if($product->stock>0)<form method="POST" action="{{ route('cart.add',$product) }}" class="d-flex gap-2">@csrf<input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}" class="form-control w-25"><button class="btn btn-primary">+ Keranjang</button></form>
@else<div class="alert alert-warning">Stok habis</div>@endif</div></div></div>
@if($product->gallery)<div class="row g-2 mb-3">@foreach($product->gallery as $g)<div class="col-3"><a href="{{ asset('storage/'.$g) }}" target="_blank"><img src="{{ asset('storage/'.$g) }}" class="img-fluid rounded-3" alt="Foto {{ $product->name }}"></a></div>@endforeach</div>@endif
<div class="card p-4 mb-3"><h4>Ulasan pembeli</h4>@forelse($product->reviews()->with('user')->latest()->get() as $v)<p><b>{{ $v->user->name }}</b> <span class="text-warning">{{ str_repeat('★',$v->rating) }}</span><br>{{ $v->comment }}</p>@empty<p class="text-muted">Belum ada ulasan.</p>@endforelse
@auth<form method="POST" action="{{ route('reviews.store',$product) }}" class="d-flex flex-wrap gap-2">@csrf<select name="rating" class="form-select w-auto">@for($i=5;$i>0;$i--)<option value="{{ $i }}">{{ $i }} bintang</option>@endfor</select><input name="comment" class="form-control w-auto flex-grow-1" placeholder="Tulis ulasan (setelah pesanan selesai)"><button class="btn btn-primary">Kirim</button></form>@endauth</div>
@if($related->count())<h4 class="fw-bold">Produk terkait</h4><div class="row g-3">@foreach($related as $product) @include('products.card') @endforeach</div>@endif
@endsection