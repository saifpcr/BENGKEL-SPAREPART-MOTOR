@extends('layouts.shop')
@section('title','Pesanan')
@section('content')
<h2 class="fw-bold">{{ $admin ? 'Kelola Pesanan' : 'Pesanan Saya' }}</h2>
@forelse($orders as $o)<div class="card p-3 mb-3"><div class="d-flex justify-content-between"><b>{{ $o->order_number }}</b><span class="badge bg-dark">{{ ucfirst($o->status) }}</span></div>
<small class="text-muted">{{ $o->created_at->format('d/m/Y H:i') }} &middot; {{ strtoupper($o->payment_method) }} @if($admin)&middot; {{ $o->user->name }}@endif</small>
@foreach($o->items as $i)<div>{{ $i->product->name ?? 'Produk' }} &times; {{ $i->quantity }}</div>@endforeach
<div>{{ $o->shipping_address }}</div><b>Rp {{ number_format($o->total_price,0,',','.') }}</b>
@php($pay = $o->payments->first())
<div>Pembayaran: {{ $pay->payment_status ?? '-' }} &middot; <a href="{{ route('orders.invoice',$o) }}">Invoice</a>@if($pay?->proof_of_payment) &middot; <a href="{{ route('orders.proof',$o) }}" target="_blank">Lihat bukti</a>@endif</div>
@if(!$admin && $o->payment_method==='transfer' && $o->status!=='batal' && $pay?->payment_status!=='lunas')<div class="alert alert-info my-2">Transfer ke {{ config('toko.rekening') }}<form method="POST" action="{{ route('orders.upload',$o) }}" enctype="multipart/form-data" class="d-flex gap-2 mt-2">@csrf<input type="file" name="proof" accept="image/*" class="form-control" required><button class="btn btn-primary">Kirim bukti</button></form></div>@endif
@if($admin)
@if($pay && $pay->payment_status!=='lunas')<form method="POST" action="{{ route('admin.orders.verify',$o) }}" class="mt-2">@csrf @method('PATCH')<button name="payment_status" value="lunas" class="btn btn-sm btn-success">Tandai lunas</button> <button name="payment_status" value="ditolak" class="btn btn-sm btn-outline-danger">Tolak</button></form>@endif
@if($o->phone)<a target="_blank" href="https://wa.me/{{ preg_replace(['/\D/','/^0/'],['','62'],$o->phone) }}?text={{ urlencode('Pesanan '.$o->order_number.' berstatus: '.$o->status) }}">Kabari via WhatsApp</a>@endif
@endif
@if($admin && !in_array($o->status,['selesai','batal']))<form method="POST" action="{{ route('admin.orders.update',$o) }}" class="d-flex gap-2 mt-2">@csrf @method('PATCH')<select name="status" class="form-select w-auto">@foreach(['diproses','dikirim','selesai','batal'] as $s)<option>{{ $s }}</option>@endforeach</select><button class="btn btn-primary">Simpan</button></form>@endif
</div>@empty<p class="text-muted">Belum ada pesanan.</p>@endforelse
{{ $orders->links('pagination::bootstrap-5') }}
@endsection