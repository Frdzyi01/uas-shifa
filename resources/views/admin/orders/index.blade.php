@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Data Transaksi Penjualan</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID Order</th>
                    <th>Nama User</th>
                    <th>Email</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Tanggal Order</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->user->email }}</td>
                    <td>Rp {{ number_format($order->total_price, 2) }}</td>
                    <td>
                        <span class="badge {{ $order->status == 'completed' ? 'bg-success' : 'bg-warning' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection