
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bengkel Sparepart - Toko Sparepart Motor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #172554;
        }

        .hero {
            background: linear-gradient(120deg, #172554, #2563eb);
            color: white;
            padding: 65px 30px;
            border-radius: 15px;
            margin-top: 25px;
        }

        .product-card {
            border: none;
            border-radius: 12px;
            transition: 0.2s;
        }

        .product-card:hover {
            transform: translateY(-4px);
        }

        .product-image {
            height: 180px;
            object-fit: contain;
            padding: 15px;
            background: #fff;
        }

        .product-name:hover {
            color: #2563eb !important;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/">
            BENGKEL SPAREPART
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="/">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#kategori">Kategori</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#produk">Produk</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/login">Login</a>
                </li>
            </ul>
        </div>

    </div>
</nav>

<div class="container">

    <!-- HERO -->
    <section class="hero">
        <h1 class="fw-bold">Selamat Datang di Bengkel Sparepart</h1>

        <p class="mt-3">
            Temukan berbagai kebutuhan sparepart motor dengan mudah,
            praktis, dan harga terjangkau.
        </p>

        <a href="#produk" class="btn btn-light mt-2">
            Lihat Produk
        </a>
    </section>

    <!-- KATEGORI -->
    <section id="kategori" class="mt-5">

        <h3 class="fw-bold mb-3">Kategori Sparepart</h3>

        <div class="row">

            @forelse ($categories as $category)

                <div class="col-md-4 col-lg-3 mb-3">

                    <div class="card p-3 shadow-sm">
                        <h5>{{ $category->name }}</h5>

                        <p class="text-muted mb-0">
                            {{ $category->description ?? 'Sparepart motor' }}
                        </p>
                    </div>

                </div>

            @empty

                <p class="text-muted">
                    Belum ada kategori tersedia.
                </p>

            @endforelse

        </div>

    </section>

    <!-- PRODUK -->
    <section id="produk" class="mt-5 mb-5">

        <h3 class="fw-bold mb-3">Produk Sparepart</h3>

        <!-- FORM PENCARIAN -->
        <form action="/" method="GET" class="row g-2 mb-4">

            <div class="col-md-6">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama sparepart atau kode produk..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-md-4">
                <select name="category" class="form-select">

                    <option value="">Semua Kategori</option>

                    @foreach ($categories as $category)

                        <option
                            value="{{ $category->slug }}"
                            {{ request('category') == $category->slug ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    Cari Produk
                </button>
            </div>

        </form>

        <!-- DAFTAR PRODUK -->
        <div class="row">

            @forelse ($products as $product)

                <div class="col-md-4 col-lg-3 mb-4">

                    <div class="card product-card shadow-sm h-100">

                        @if ($product->image)

                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                class="card-img-top product-image"
                                alt="{{ $product->name }}"
                            >

                        @else

                            <div class="product-image d-flex align-items-center justify-content-center">
                                <span class="text-muted">
                                    Belum ada gambar
                                </span>
                            </div>

                        @endif

                        <div class="card-body">

                            <small class="text-muted">
                                {{ $product->category->name ?? 'Tanpa kategori' }}
                            </small>

                            <!-- NAMA PRODUK BISA DIKLIK -->
                            <a
                                href="{{ route('products.show', $product->slug) }}"
                                class="text-decoration-none text-dark"
                            >
                                <h5 class="card-title mt-2 product-name">
                                    {{ $product->name }}
                                </h5>
                            </a>

                            <h6 class="text-primary fw-bold">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </h6>

                            <p class="text-muted mb-0">
                                Stok: {{ $product->stock }}
                            </p>

                            <a
                                href="{{ route('products.show', $product->slug) }}"
                                class="btn btn-outline-primary btn-sm mt-3"
                            >
                                Lihat Detail
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-warning">
                        Produk tidak ditemukan. Silakan coba kata kunci lainnya.
                    </div>
                </div>

            @endforelse

        </div>

    </section>

</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-3">
    <p class="mb-0">
        © {{ date('Y') }} Bengkel Sparepart - Rumbai, Pekanbaru
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
