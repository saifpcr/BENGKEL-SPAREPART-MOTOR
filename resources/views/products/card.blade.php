<div class="col-6 col-lg-3"><div class="card h-100 hover">
<a href="{{ route('products.show',$product->slug) }}"><img src="{{ $product->image_url }}" class="w-100 pimg" alt="{{ $product->name }}"></a>
<div class="card-body d-flex flex-column"><small class="text-muted">{{ $product->category->name ?? '-' }}</small>
<a class="fw-bold text-dark text-decoration-none" href="{{ route('products.show',$product->slug) }}">{{ $product->name }}</a>
<div class="fs-5 fw-bold my-2" style="color:#ea580c">Rp {{ number_format($product->price,0,',','.') }}</div>
<form method="POST" action="{{ route('cart.add',$product) }}" class="mt-auto">@csrf
<button class="btn btn-primary btn-sm w-100" @disabled($product->stock<1)>{{ $product->stock<1 ? 'Stok habis' : '+ Keranjang' }}</button></form>
</div></div></div>