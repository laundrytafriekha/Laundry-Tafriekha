@extends('layouts.main')

@section('title', 'Laundry Digital - Layanan Laundry Antar Jemput Terbaik')

@section('content')
    <!-- Hero Section -->
    <div class="row align-items-center py-5 mb-5">
        <div class="col-lg-6">
            <h1 class="display-3 fw-bold text-dark mb-4">
                Cucian Numpuk? <br>
                <span class="text-primary">Kami Jemput Sekarang!</span>
            </h1>
            <p class="lead text-muted mb-5">
                Solusi laundry profesional dengan opsi <strong>Cuci Kering Setrika (CKS)</strong>, <strong>Cuci Kering
                    (CK)</strong>, atau <strong>Setrika Saja (SS)</strong>. <br>Pilih paket Reguler atau Express sesuai
                kebutuhan Anda.
            </p>
            <div class="d-grid gap-3 d-sm-flex">
                @guest
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5 shadow-sm rounded-pill">Mulai
                        Langganan</a>
                    <a href="#pricing" class="btn btn-outline-secondary btn-lg px-5 rounded-pill">Lihat Harga</a>
                @else
                    @if(auth()->user()->role == 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-lg rounded-pill">Dashboard Admin</a>
                    @else
                        <a href="{{ route('customer.order.create') }}" class="btn btn-primary btn-lg rounded-pill shadow-lg">Pesan
                            Sekarang</a>
                    @endif
                @endguest
            </div>

            <div class="mt-5 d-flex align-items-center gap-4 text-muted small">
                <div class="d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> Minimal Order
                    3kg</div>
                <div class="d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> Higienis &
                    Wangi</div>
                <div class="d-flex align-items-center"><i class="fas fa-check-circle text-success me-2"></i> Antar Jemput
                </div>
            </div>
        </div>
        <div class="col-lg-6 text-center">
            <img src="https://img.freepik.com/free-vector/laundry-services-concept_23-2148566494.jpg?w=826"
                alt="Laundry Illustration" class="img-fluid rounded-4 shadow-lg"
                style="max-height: 500px; object-fit: cover;">
        </div>
    </div>

    <!-- Services Grid (Products) -->
    <div class="py-5 bg-white rounded-4 shadow-sm px-4 mb-5" id="services">
        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold text-uppercase ls-1">Layanan Kami</h6>
            <h2 class="fw-bold">Pilih Perawatan Pakaian Anda</h2>
        </div>
        <div class="row g-4">
            <!-- Product 1: CKS -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-hover transition-all text-center">
                    <div class="card-body p-4">
                        <div class="icon-box bg-primary-subtle text-primary rounded-circle mb-4 mx-auto d-flex align-items-center justify-content-center"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-tshirt fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Cuci Kering Setrika (CKS)</h4>
                        <p class="text-muted">Paket komplit! Pakaian dicuci bersih, dikeringkan, dan disetrika rapi dengan
                            pewangi premium. Siap langsung pakai.</p>
                        <hr>
                        <p class="small fw-bold text-dark">Mulai Rp 6.000 / kg</p>
                    </div>
                </div>
            </div>
            <!-- Product 2: CK -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-hover transition-all text-center">
                    <div class="card-body p-4">
                        <div class="icon-box bg-info-subtle text-info rounded-circle mb-4 mx-auto d-flex align-items-center justify-content-center"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-wind fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Cuci Kering (CK)</h4>
                        <p class="text-muted">Untuk yang ingin hemat atau punya setrika sendiri. Pakaian dicuci bersih dan
                            dikeringkan mesin (tanpa setrika).</p>
                        <hr>
                        <p class="small fw-bold text-dark">Mulai Rp 5.000 / kg</p>
                    </div>
                </div>
            </div>
            <!-- Product 3: SS -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-hover transition-all text-center">
                    <div class="card-body p-4">
                        <div class="icon-box bg-warning-subtle text-warning rounded-circle mb-4 mx-auto d-flex align-items-center justify-content-center"
                            style="width: 80px; height: 80px;">
                            <i class="fas fa-burn fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Setrika Saja (SS)</h4>
                        <p class="text-muted">Sudah mencuci tapi malas menyetrika? Serahkan pada kami! Pakaian rapi, bebas
                            kusut, licin.</p>
                        <hr>
                        <p class="small fw-bold text-dark">Mulai Rp 4.600 / kg</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Pricing Table -->
    <div class="py-5 mb-5" id="pricing">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Daftar Harga Lengkap</h2>
            <p class="text-muted">Transparan tanpa biaya tersembunyi. Minimal order 3 kg.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="table-responsive shadow rounded-4">
                    <table class="table table-hover mb-0 bg-white" style="vertical-align: middle;">
                        <thead class="bg-primary text-white text-center">
                            <tr>
                                <th class="py-3" width="30%">Paket Waktu</th>
                                <th class="py-3">CKS (Cuci Kering Setrika)</th>
                                <th class="py-3">CK (Cuci Kering)</th>
                                <th class="py-3">SS (Setrika Saja)</th>
                            </tr>
                        </thead>
                        <tbody class="text-center border-bottom-0">
                            <tr>
                                <td class="fw-bold text-start ps-4">Reguler 4 Hari</td>
                                <td>Rp 6.000</td>
                                <td>Rp 5.000</td>
                                <td>Rp 4.600</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-start ps-4">Reguler 3 Hari</td>
                                <td>Rp 7.000</td>
                                <td>Rp 6.000</td>
                                <td>Rp 5.600</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-start ps-4">Reguler 2 Hari</td>
                                <td>Rp 9.000</td>
                                <td>Rp 7.500</td>
                                <td>Rp 6.600</td>
                            </tr>
                            <tr class="table-light">
                                <td class="fw-bold text-start ps-4 text-primary">Express > 1 Hari</td>
                                <td class="fw-bold text-primary">Rp 13.000</td>
                                <td class="fw-bold text-primary">Rp 10.000</td>
                                <td class="fw-bold text-primary">Rp 8.800</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-start ps-4 text-danger">Express < 24 Jam</td>
                                <td class="fw-bold text-danger">Rp 18.000</td>
                                <td class="fw-bold text-danger">Rp 14.000</td>
                                <td class="fw-bold text-danger">Rp 12.000</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-start ps-4 text-danger">Express < 12 Jam</td>
                                <td class="fw-bold text-danger">Rp 25.000</td>
                                <td class="fw-bold text-danger">Rp 20.000</td>
                                <td class="text-muted">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-start ps-4 text-danger">Express < 6 Jam</td>
                                <td class="fw-bold text-danger">Rp 35.000</td>
                                <td class="fw-bold text-danger">Rp 30.000</td>
                                <td class="text-muted">-</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p class="text-muted text-center mt-3 small">*Harga per kg. Syarat & Ketentuan Berlaku.</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-3 mt-5 rounded-top-3">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <h4 class="fw-bold text-primary mb-3">Laundry Digital</h4>
                    <p class="text-white-50">
                        Layanan laundry profesional berbasis digital. Kami mengutamakan kualitas, kecepatan, dan kenyamanan
                        pelanggan.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-facebook"></i></a>
                    </div>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3">Hubungi Kami</h5>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> Jl. Merdeka No. 10 Jakarta</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> +62 812 3456 7890</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i> help@laundrydigital.com</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3">Jam Operasional</h5>
                    <ul class="list-unstyled text-white-50">
                        <li class="d-flex justify-content-between mb-2"><span>Senin - Jumat</span> <span>08:00 -
                                20:00</span></li>
                        <li class="d-flex justify-content-between mb-2"><span>Sabtu - Minggu</span> <span>09:00 -
                                18:00</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
@endsection