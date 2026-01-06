@extends('layouts.main')

@section('title', 'Profil Saya')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Pengaturan Profil</h2>
                <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('customer.profile.update') }}" method="POST">
                        @csrf

                        <div class="row mb-4">
                            <div class="col-md-3 text-center mb-3 mb-md-0">
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center text-primary"
                                    style="width: 100px; height: 100px; font-size: 40px;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="mt-2 text-muted fw-bold">{{ auth()->user()->role }}</div>
                            </div>
                            <div class="col-md-9">
                                <div class="mb-3">
                                    <label class="form-label text-muted small fw-bold">NAMA LENGKAP</label>
                                    <input type="text" name="name" class="form-control form-control-lg"
                                        value="{{ auth()->user()->name }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-muted small fw-bold">EMAIL (Read-only)</label>
                                    <input type="email" class="form-control bg-light" value="{{ auth()->user()->email }}"
                                        readonly disabled>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">
                        <h5 class="fw-bold mb-3 text-primary">Informasi Kontak</h5>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">NOMOR WHATSAPP</label>
                            <input type="text" name="phone" class="form-control" value="{{ auth()->user()->phone }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">ALAMAT UTAMA</label>
                            <textarea name="address" class="form-control" rows="3"
                                required>{{ auth()->user()->address }}</textarea>
                            <div class="form-text">Alamat ini akan digunakan sebagai default penjemputan.</div>
                        </div>

                        <hr class="my-4">
                        <h5 class="fw-bold mb-3 text-primary">Keamanan</h5>

                        <div class="alert alert-info small">
                            <i class="fas fa-info-circle me-1"></i> Biarkan kosong jika tidak ingin mengganti password.
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">PASSWORD BARU</label>
                                <input type="password" name="password" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small fw-bold">KONFIRMASI PASSWORD</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Simpan Perubahan</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection