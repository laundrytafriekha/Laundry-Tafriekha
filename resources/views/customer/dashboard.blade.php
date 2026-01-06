@extends('layouts.main')

@section('title', 'Dashboard Pelanggan')

@section('content')
    <div class="row mb-5 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold text-dark">Selamat Datang, <span class="text-primary">{{ auth()->user()->name }}</span> 👋
            </h2>
            <p class="text-muted mb-0">Kelola pesanan laundry Anda dengan mudah di sini.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="{{ route('customer.order.create') }}" class="btn btn-primary btn-lg rounded-pill px-4 shadow-sm">
                <i class="fas fa-plus me-2"></i>Buat Pesanan Baru
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column: Active Orders & Stats -->
        <div class="col-md-8">

            <!-- Quick Stats Row -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm bg-primary text-white h-100 position-relative overflow-hidden">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-uppercase opacity-75 small fw-bold">Pesanan Aktif</h6>
                                    <h2 class="display-4 fw-bold mb-0">{{ $activeOrders->count() }}</h2>
                                </div>
                                <i class="fas fa-tshirt fa-4x opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm bg-white h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center h-100">
                                <div>
                                    <h6 class="text-uppercase text-muted small fw-bold">Total Pengeluaran</h6>
                                    <h4 class="fw-bold text-dark mb-0">Rp
                                        {{ number_format($historyOrders->sum('total_amount')) }}</h4>
                                    <small class="text-success"><i class="fas fa-arrow-up"></i> Bulan ini</small>
                                </div>
                                <div class="icon-box bg-light rounded-circle p-3 text-primary">
                                    <i class="fas fa-history fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <h5 class="fw-bold mb-3">Pesanan Sedang Berjalan</h5>
            @if($activeOrders->count() > 0)
                @foreach($activeOrders as $order)
                    <div class="card border-0 shadow-sm mb-3 border-start border-4 border-primary">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <h6 class="fw-bold mb-1">Order #{{ $order->order_number }}</h6>
                                    <span class="badge bg-primary rounded-pill mb-2">{{ ucfirst($order->service_type) }}</span>
                                    <p class="text-muted small mb-0"><i class="far fa-clock me-1"></i>
                                        {{ $order->created_at->diffForHumans() }}</p>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-warning text-dark mb-2">{{ ucfirst($order->status) }}</span><br>
                                    <a href="{{ route('customer.tracking') }}"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-4">Lacak & Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="card border-0 border-dashed shadow-none bg-light text-center py-5">
                    <div class="card-body">
                        <i class="fas fa-basket-shopping fa-3x text-muted mb-3 opacity-50"></i>
                        <h5 class="text-muted">Tidak ada cucian yang sedang diproses.</h5>
                        <p class="small text-muted mb-0">Santai sejenak atau buat pesanan baru!</p>
                    </div>
                </div>
            @endif

        </div>

        <!-- Right Column: Recent History -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Riwayat Terakhir</h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($historyOrders as $order)
                            <li class="list-group-item p-3 border-light">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="text-dark">#{{ Str::substr($order->order_number, -6) }}</strong>
                                    <span class="badge bg-secondary rounded-pill"
                                        style="font-size: 0.7rem;">{{ ucfirst($order->status) }}</span>
                                </div>
                                <div class="d-flex justify-content-between small">
                                    <span class="text-muted">{{ $order->created_at->format('d M') }}</span>
                                    <span class="fw-bold text-dark">Rp {{ number_format($order->total_amount) }}</span>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-4">Belum ada riwayat.</li>
                        @endforelse
                    </ul>
                </div>
                <div class="card-footer bg-white text-center py-3 border-0">
                    <a href="#" class="text-decoration-none small fw-bold">Lihat Semua Riwayat <i
                            class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>

            <!-- Promo Banner (Static) -->
            <div class="card border-0 shadow-sm mt-4 bg-gradient-primary text-white overflow-hidden"
                style="background: linear-gradient(45deg, #0d6efd, #0dcaf0);">
                <div class="card-body p-4 position-relative">
                    <h5 class="fw-bold position-relative z-1">Diskon 20%</h5>
                    <p class="small position-relative z-1">Untuk cuci bedcover minggu ini! Gunakan kode:
                        <strong>BERSIH20</strong></p>
                    <i class="fas fa-tag fa-5x position-absolute top-0 end-0 opacity-25 me-n3 mt-n2"></i>
                </div>
            </div>
        </div>
    </div>
@endsection