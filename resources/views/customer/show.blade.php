@extends('layouts.main')

@section('title', 'Detail Pesanan')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between mb-3">
                <h3>Detail Pesanan #{{ $order->order_number }}</h3>
                <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-6">
                            <strong>Status:</strong> <span class="badge bg-primary">{{ $order->status }}</span>
                        </div>
                        <div class="col-6 text-end">
                            <strong>Tanggal:</strong> {{ $order->created_at->format('d M Y') }}
                        </div>
                    </div>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Layanan</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->service->name }}</td>
                                    <td>{{ $item->quantity }} {{ $item->service->unit_type }}</td>
                                    <td>Rp {{ number_format($item->price_per_unit) }}</td>
                                    <td>Rp {{ number_format($item->subtotal) }}</td>
                                </tr>
                            @endforeach
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Total</td>
                                <td class="fw-bold">Rp {{ number_format($order->total_amount) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection