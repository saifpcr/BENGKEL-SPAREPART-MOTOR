@extends('layouts.shop')
@section('title','Pengguna')
@section('content')
<h2 class="fw-bold">Pengguna</h2><div class="card p-3 table-responsive"><table class="table"><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Terdaftar</th></tr>@foreach($users as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->role }}</td><td>{{ $u->created_at->format('d/m/Y') }}</td></tr>@endforeach</table>{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection