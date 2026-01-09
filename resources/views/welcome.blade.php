<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS CUSTOM (JADI SATU) -->
    <style>
        /* HERO / BANNER */
        .hero {
            background: #f5f5f5 url('/images/banner.jpg') center/cover no-repeat;
            height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .hero-title {
            font-size: 48px;
            font-weight: bold;
            background: #fff;
            padding: 10px 30px;
            display: inline-block;
        }

        .hero-subtitle {
            margin-top: 15px;
            font-size: 16px;
            color: #333;
        }

        /* PRODUCT CARD */
        .product-card {
            border: none;
            text-align: center;
            transition: 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-card img {
            max-height: 180px;
            object-fit: contain;
            padding: 20px;
        }

        .product-card h5 {
            font-weight: bold;
            margin-top: 10px;
        }

        .product-card p {
            font-size: 14px;
            color: #555;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-md navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">UAS Shifa Mardatila</a>

            <ul class="navbar-nav ms-auto">
                @guest
                <li class="nav-item">
                    <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Login</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('register') }}" class="btn btn-outline-light">Register</a>
                </li>
                @else

                @if(Auth::user()->role === 'admin')
                <li class="nav-item">
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-warning me-2">Dashboard Orders</a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-info me-2">Manage Users</a>
                </li>
                @endif

                <li class="nav-item">
                    <a href="{{ route('cart.index') }}" class="btn btn-success me-2">Keranjang</a>
                </li>
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle text-light" data-bs-toggle="dropdown">
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                               document.getElementById('logout-form').submit();">
                                Logout
                            </a>
                        </li>
                    </ul>
                </li>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
                @endguest
            </ul>
        </div>
    </nav>

    <!-- ALERTS -->
    <div class="container mt-3">
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
    </div>

    <!-- HERO / CAROUSEL -->
    <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            @foreach($products as $key => $p)
            @php
            // Handle image logic again for the banner
            $bannerImg = $p->foto ?? null;
            if ($bannerImg && !Str::startsWith($bannerImg, 'http')) {
            $bannerImg = asset('produk/'.$bannerImg);
            }
            if (!$bannerImg) $bannerImg = 'https://via.placeholder.com/1200x400?text=No+Image';
            @endphp
            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                <!-- Background Image with Overlay -->
                <div style="
                    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ $bannerImg }}') center/cover no-repeat;
                    height: 500px;
                    display: flex;
                    align-items: center;
                    color: white;
                ">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-8">
                                <h1 class="display-4 fw-bold text-uppercase">{{ $p->name }}</h1>
                                <p class="lead">{{ Str::limit($p->description ?? '', 150) }}</p>
                                <h3 class="text-warning mb-4">Rp {{ number_format($p->price ?? 0, 0, ',', '.') }}</h3>

                                @auth
                                <form method="POST" action="{{ route('cart.add', $p->id) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-primary btn-lg px-5">Beli Sekarang</button>
                                </form>
                                @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5">Login untuk Beli</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- PRODUK -->
    <div class="container mt-5">
        <div class="row">
            @foreach($products as $p)
            <div class="col-md-3 mb-5 text-center">
                <div class="product-item">
                    <!-- Handle Image Source: Handle various keys -->
                    @php
                    // API returns 'foto' per dump
                    $imgSrc = $p->foto ?? null;

                    // If local file (no http), ensure asset()
                    if ($imgSrc && !Str::startsWith($imgSrc, 'http')) {
                    $imgSrc = asset('produk/'.$imgSrc);
                    }

                    // Fallback
                    if (!$imgSrc) $imgSrc = 'https://via.placeholder.com/200?text=No+Image';
                    @endphp

                    <div class="mx-auto mb-3" style="width: 200px; height: 200px;">
                        <img src="{{ $imgSrc }}" class="w-100 h-100 rounded-circle shadow" alt="{{ $p->name ?? 'Product' }}" style="object-fit: cover;">
                    </div>

                    <h5 class="fw-bold mb-2 text-uppercase">{{ $p->name }}</h5>
                    <p class="text-muted small">{{ Str::limit($p->description, 100) }}</p>
                    <h6 class="text-primary fw-bold mb-3">Rp {{ number_format($p->price, 0, ',', '.') }}</h6>

                    @auth
                    <form method="POST" action="{{ route('cart.add', $p->id) }}" class="d-inline-block">
                        @csrf
                        <button class="btn btn-outline-primary rounded-pill px-4">
                            Tambah ke Keranjang
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Login untuk Pesan
                    </a>
                    @endauth
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination Links -->
        <div class="d-flex justify-content-end mt-4">
            @if($products->hasPages())
            {{ $products->links() }}
            @else
            <nav aria-label="Page navigation">
                <ul class="pagination mb-0">
                    <li class="page-item disabled">
                        <span class="page-link">&lsaquo;</span>
                    </li>
                    <li class="page-item active" aria-current="page">
                        <span class="page-link">1</span>
                    </li>
                    <li class="page-item disabled">
                        <span class="page-link">&rsaquo;</span>
                    </li>
                </ul>
            </nav>
            @endif
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>