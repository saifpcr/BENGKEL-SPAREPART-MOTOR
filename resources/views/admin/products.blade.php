<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Bengkel Sparepart</title>

    @include('layouts.theme')
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark" style="background-color: #172554;">
        <div class="container">
            <a href="{{ route('admin.dashboard') }}" class="navbar-brand">
                BENGKEL SPAREPART - ADMIN
            </a>

            <div class="text-white">
                Halo, {{ Auth::user()->name }}

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm ms-2">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2>Kelola Produk</h2>
                <p>Daftar produk sparepart motor.</p>
            </div>

            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                + Tambah Produk
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>No.</th>
                                <th>Nama Produk</th>
                                <th>SKU</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->sku }}</td>
                                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td>{{ $product->stock }}</td>
                                    <td>{{ $product->category->name ?? '-' }}</td>

                                    <td>
                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                           class="btn btn-warning btn-sm mb-1">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.products.destroy', $product->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm mb-1">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        Belum ada produk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mt-3">
            Kembali ke Dashboard
        </a>

    </div>

</body>
</html>
