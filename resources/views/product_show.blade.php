<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>{{ $product['nama'] ?? 'Detail Produk' }}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">Website Produk</a>
  </div>
</nav>

<div class="container py-4">
  <div class="card">
    <div class="row g-0">
      <div class="col-md-5">
        <img src="{{ $product['gambar'] ?? 'https://via.placeholder.com/800x600?text=No+Image' }}" class="img-fluid" alt="{{ $product['nama'] }}">
      </div>
      <div class="col-md-7">
        <div class="card-body">
          <h3 class="card-title">{{ $product['nama'] }}</h3>
          <h5 class="text-primary">Rp {{ number_format($product['harga'] ?? 0) }}</h5>
          <p class="card-text">{{ $product['deskripsi'] ?? '-' }}</p>
          <a href="{{ route('home') }}" class="btn btn-secondary">Kembali</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
