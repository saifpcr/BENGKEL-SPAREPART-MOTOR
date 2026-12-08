@extends('layouts.shop')
@section('title','Kategori')
@section('content')
<h2 class="fw-bold">Kelola Kategori</h2>
<form method="POST" action="{{ route('admin.categories.store') }}" class="card p-3 mb-3 d-flex flex-row flex-wrap gap-2">@csrf<input name="name" class="form-control w-auto" placeholder="Nama baru" required><input name="description" class="form-control w-auto flex-grow-1" placeholder="Deskripsi"><button class="btn btn-primary">Tambah</button></form>
@foreach($categories as $c)<div class="card p-3 mb-2"><form method="POST" action="{{ route('admin.categories.update',$c) }}" class="d-flex flex-wrap gap-2">@csrf @method('PUT')<input name="name" value="{{ $c->name }}" class="form-control w-auto" required><input name="description" value="{{ $c->description }}" class="form-control w-auto flex-grow-1"><button class="btn btn-outline-dark">Simpan</button></form>
<form method="POST" action="{{ route('admin.categories.destroy',$c) }}" onsubmit="return confirm('Hapus kategori?')">@csrf @method('DELETE')<small>{{ $c->products_count }} produk</small> <button class="btn btn-link text-danger btn-sm">Hapus</button></form></div>@endforeach
@endsection