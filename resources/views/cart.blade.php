<!doctype html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">
        <h3>Keranjang Belanja</h3>

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        <table class="table">
            <tr>
                <th>Produk</th>
                <th>Qty</th>
                <th>Total</th>
            </tr>

            @php $grand=0; @endphp
            @foreach($carts as $c)
            @php $total=$c->qty*$c->price; $grand+=$total; @endphp
            <tr>
                <td>
                    <img src="{{ Str::startsWith($c->image, 'http') ? $c->image : asset('produk/'.$c->image) }}" width="50" style="margin-right: 10px;">
                    {{ $c->product_name }}
                </td>
                <td>
                    <form action="{{ route('cart.update', $c->id) }}" method="POST" class="d-flex" style="width: 150px;">
                        @csrf
                        @method('PATCH')
                        <input type="number" name="qty" value="{{ $c->qty }}" class="form-control me-2" min="1">
                        <button type="submit" class="btn btn-sm btn-primary">Update</button>
                    </form>
                </td>
                <td>Rp {{ number_format($total) }}</td>
            </tr>
            @endforeach
            <tr>
                <th colspan="2">Grand Total</th>
                <th>Rp {{ number_format($grand) }}</th>
            </tr>
        </table>

        <form method="POST" action="{{ route('cart.checkout') }}">
            @csrf
            <button class="btn btn-primary">Checkout</button>
        </form>

        <a href="/" class="btn btn-secondary mt-3">Tambah Produk Lain</a>
    </div>

</body>

</html>