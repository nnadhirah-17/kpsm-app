@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-5 col-lg-4">
            
            <div class="text-center mb-4">
                <img src="{{ asset('images/logo-klinik.png') }}" 
                     alt="Logo Klinik" 
                     class="img-fluid mb-2 bg-white rounded p-1 shadow-sm" 
                     style="max-height: 90px;">
                <h4 class="mt-2 fw-bold text-dark">Reset Password</h4>
                <p class="text-muted small">Masukkan email yang terdaftar untuk mengubah password.</p>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-primary py-2 border-0"></div>

                <div class="card-body p-4">
                    
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show small" role="alert">
                            <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label text-muted small fw-bold text-uppercase">{{ __('Alamat Email') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-primary"><i class="bi bi-envelope-at-fill"></i></span>
                                <input id="email" type="email" class="form-control border-start-0 bg-light ps-1 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="name@gmail.com">
                            </div>
                            @error('email')
                                <span class="invalid-feedback d-block small mt-1" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary py-2 fw-bold rounded-3 shadow-sm">
                                {{ __('KIRIM LINK RESET') }} <i class="bi bi-send-fill ms-2"></i>
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-decoration-none text-muted small fw-bold">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Login
                </a>
            </div>

            <div class="text-center mt-5 text-muted small">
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