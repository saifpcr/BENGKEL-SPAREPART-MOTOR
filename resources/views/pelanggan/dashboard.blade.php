<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan - Bengkel Sparepart</title>

    @include('layouts.theme')
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark" style="background-color: #172554;">
        <div class="container">
            <span class="navbar-brand">BENGKEL SPAREPART</span>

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
        <h2>Dashboard Pelanggan</h2>
        <p>Selamat datang di akun pelanggan Bengkel Sparepart.</p>

        <div class="card shadow-sm p-4 mt-4">
            <h5>Belanja Sparepart Motor</h5>
            <p>Lihat berbagai produk sparepart motor yang tersedia.</p>
            <a href="{{ route('home') }}" class="btn btn-primary" style="width: fit-content;">
                Lihat Produk
            </a>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-dark mt-2" style="width: fit-content;">Pesanan Saya</a>
        </div>
    </div>

</body>
</html>
