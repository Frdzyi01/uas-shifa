<!doctype html>
<html>
<head>
    <title>Keranjang</title>
    <link href="{{ asset('assets/dist/css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Keranjang Anda</h2>

    <table class="table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($carts as $item)
                <tr>
                    <td>{{ $item->product->nama }}</td>
                    <td>Rp {{ number_format($item->product->price,0,',','.') }}</td>
                    <td>{{ $item->qty }}</td>
                    <td>
                        Rp {{ number_format($item->product->price * $item->qty,0,',','.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="/" class="btn btn-secondary">Kembali</a>
</div>

</body>
</html>
