<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','Toko Sparepart Motor') - Bengkel Sparepart</title>@include('layouts.theme')</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark sticky-top"><div class="container">
<a class="navbar-brand fw-bold" href="{{ route('home') }}"><img src="{{ asset('logo.svg') }}" width="30" height="30" alt=""> Bengkel Sparepart</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="menu"><div class="navbar-nav ms-auto align-items-lg-center">
<a class="nav-link" href="{{ route('home') }}#produk">Produk</a>
<a class="nav-link" href="{{ route('cart.index') }}"><i class="bi bi-cart3"></i> Keranjang <span class="badge bg-warning text-dark">{{ array_sum(session('cart', [])) }}</span></a>
@auth
<a class="nav-link" href="{{ route('dashboard') }}"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</a>
<form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-link btn btn-link">Logout</button></form>
@else
<a class="nav-link" href="{{ route('login') }}">Login</a><a class="nav-link" href="{{ route('register') }}">Daftar</a>
@endauth
</div></div></div></nav>
<main class="container py-4 flex-grow-1">
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@yield('content')
</main>
<footer class="text-white-50 py-4 mt-4" style="background:#0f1b3d"><div class="container d-flex flex-wrap justify-content-between gap-3">
<div><b class="text-white">Bengkel Sparepart</b><br>Suku cadang motor di Rumbai, Pekanbaru</div>
<div><i class="bi bi-telephone"></i> {{ config('toko.telepon') }}<br><i class="bi bi-envelope"></i> {{ config('toko.email') }}</div>
<div><a class="link-light" href="{{ route('about') }}">Tentang & Kebijakan</a><br>&copy; {{ date('Y') }}</div></div></footer>
<a href="https://wa.me/{{ config('toko.wa') }}" target="_blank" class="btn btn-success rounded-circle position-fixed bottom-0 end-0 m-3 fs-4" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>