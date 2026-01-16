@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-6 col-lg-5">
            
            <div class="text-center mb-4">
                <img src="{{ asset('images/logo-klinik.png') }}" 
                     alt="Logo Klinik" 
                     class="img-fluid mb-2 bg-white rounded p-1 shadow-sm" 
                     style="max-height: 90px;">
                <h4 class="mt-2 fw-bold text-dark">Registrasi Akun Baru</h4>
                <p class="text-muted small">Lengkapi data di bawah untuk mendaftar ke sistem klinik</p>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-primary py-2 border-0"></div>

                <div class="card-body p-4 p-md-5">
                    
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label text-muted small fw-bold text-uppercase">{{ __('Nama Lengkap') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-primary"><i class="bi bi-person-fill"></i></span>
                                <input id="name" type="text" class="form-control border-start-0 bg-light ps-1 @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Nama Perawat / Dokter">
                            </div>
                            @error('name')
                                <span class="invalid-feedback d-block small" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label text-muted small fw-bold text-uppercase">{{ __('Alamat Email') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-primary"><i class="bi bi-envelope-fill"></i></span>
                                <input id="email" type="email" class="form-control border-start-0 bg-light ps-1 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="contoh@gmail.com">
                            </div>
                            @error('email')
                                <span class="invalid-feedback d-block small" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label text-muted small fw-bold text-uppercase">{{ __('Password') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-primary"><i class="bi bi-lock-fill"></i></span>
                                <input id="password" type="password" class="form-control border-start-0 bg-light ps-1 @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
                            </div>
                            @error('password')
                                <span class="invalid-feedback d-block small" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password-confirm" class="form-label text-muted small fw-bold text-uppercase">{{ __('Konfirmasi Password') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-primary"><i class="bi bi-check-circle-fill"></i></span>
                                <input id="password-confirm" type="password" class="form-control border-start-0 bg-light ps-1" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password">
                            </div>
                        </div>

                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-primary py-2 fw-bold rounded-3 shadow-sm">
                                <i class="bi bi-person-plus-fill me-2"></i> {{ __('DAFTAR SEKARANG') }}
                            </button>
                        </div>

                        <div class="text-center">
                            <p class="small text-muted mb-0">Sudah memiliki akun?</p>
                            <a href="{{ route('login') }}" class="fw-bold text-decoration-none text-primary">
                                Masuk Disini <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                    </form>
                </div>
            </div>
            
            <div class="text-center mt-4 text-muted small">
                &copy; {{ date('Y') }} {{ config('app.name', 'Klinik') }}. All rights reserved.
            </div>

        </div>
    </div>
</div>

<style>
    body {
        background-color: #f8f9fa;
    }
    .form-control:focus {
        box-shadow: none;
        background-color: #fff;
        border-color: #0d6efd;
    }
    .input-group-text {
        border-color: #ced4da;
    }
    .card:hover {
        transform: translateY(-5px);
        transition: all 0.3s ease;
    }
</style>
@endsection