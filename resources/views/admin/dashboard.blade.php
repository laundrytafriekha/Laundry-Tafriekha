@extends('layouts.main')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Overview Dashboard</h2>
        <span class="text-muted">{{ date('l, d F Y') }}</span>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 overflow-hidden">
                <div class="card-body position-relative">
                    <h6 class="text-uppercase text-muted small fw-bold mb-2">Total Pendapatan</h6>
                    <h3 class="fw-bold text-primary mb-0">Rp {{ number_format($stats['total_revenue']) }}</h3>
                    <i class="fas fa-wallet position-absolute bottom-0 end-0 p-3 opacity-10 fa-4x text-primary"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 overflow-hidden">
                <div class="card-body position-relative">
                    <h6 class="text-uppercase text-muted small fw-bold mb-2">Pesanan Aktif</h6>
                    <h3 class="fw-bold text-warning mb-0">{{ $stats['active_orders'] }}</h3>
                    <i class="fas fa-spinner position-absolute bottom-0 end-0 p-3 opacity-10 fa-4x text-warning"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 overflow-hidden">
                <div class="card-body position-relative">
                    <h6 class="text-uppercase text-muted small fw-bold mb-2">Pesanan Baru</h6>
                    <h3 class="fw-bold text-danger mb-0">{{ $stats['pending_orders'] }}</h3>
                    <i class="fas fa-bell position-absolute bottom-0 end-0 p-3 opacity-10 fa-4x text-danger"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 overflow-hidden">
                <div class="card-body position-relative">
                    <h6 class="text-uppercase text-muted small fw-bold mb-2">Selesai</h6>
                    <h3 class="fw-bold text-success mb-0">{{ $stats['completed_orders'] }}</h3>
                    <i class="fas fa-check-circle position-absolute bottom-0 end-0 p-3 opacity-10 fa-4x text-success"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Chart Section (Dummy Data for visual) -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Statistik Mingguan (Simulasi)</h6>
                </div>
                <div class="card-body">
                    <canvas id="orderChart" height="150"></canvas>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Menu Cepat Admin</h6>
                </div>
                <div class="card-body d-grid gap-3">
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary py-3 text-start">
                        <i class="fas fa-list-alt me-2"></i> Kelola Semua Pesanan
                    </a>
                    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-dark py-3 text-start">
                        <i class="fas fa-users me-2"></i> Data Pelanggan
                    </a>
                    <div class="p-3 bg-light rounded text-center">
                        <small class="text-muted d-block mb-2">Butuh Bantuan?</small>
                        <a href="#" class="btn btn-sm btn-success rounded-pill px-4">Hubungi Developer</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('orderChart').getContext('2d');
            const orderChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                    datasets: [{
                        label: 'Pesanan Masuk',
                        data: [12, 19, 3, 5, 2, 3, 10], // Dummy Data
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13, 110, 253, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                display: false
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        </script>
    @endpush
@endsection