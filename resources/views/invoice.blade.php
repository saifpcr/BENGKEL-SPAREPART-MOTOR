@extends('layouts.shop')
@section('title','Invoice '.$order->order_number)
@section('content')
<style>@media print{nav,footer,.no-print,.position-fixed{display:none!important}}</style>
<div class="card p-4"><h3>Invoice {{ $order->order_number }}</h3><p>{{ $order->created_at->format('d/m/Y') }}<br>{{ $order->user->name }} &middot; {{ $order->phone }}<br>{{ $order->delivery_method==='ambil' ? 'Ambil di bengkel' : $order->shipping_address }}</p>
<table class="table">@foreach($order->items as $i)<tr><td>{{ $i->product->name ?? 'Produk' }} &times; {{ $i->quantity }}</td><td class="text-end">Rp {{ number_format($i->subtotal,0,',','.') }}</td></tr>@endforeach
<tr><td>Ongkos kirim</td><td class="text-end">Rp {{ number_format($order->total_price-$order->items->sum('subtotal'),0,',','.') }}</td></tr><tr><th>Total</th><th class="text-end">Rp {{ number_format($order->total_price,0,',','.') }}</th></tr></table>
<button onclick="print()" class="btn btn-primary no-print">Cetak</button></div>
@endsection