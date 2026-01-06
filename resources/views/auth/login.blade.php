@extends('layouts.main')

@section('title', 'Login - Laundry Digital')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h3 class="text-center mb-4">Login</h3>
                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Masuk</button>
                        <div class="text-center mt-3">
                            <small>Belum punya akun? <a href="{{ route('register') }}">Daftar disini</a></small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection