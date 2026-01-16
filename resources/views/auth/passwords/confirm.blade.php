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
                <h4 class="mt-2 fw-bold text-dark">Konfirmasi Akses</h4>
                <p class="text-muted small">Demi keamanan, silakan konfirmasi password Anda sebelum melanjutkan.</p>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-primary py-2 border-0"></div>

                <div class="card-body p-4">

                    <form method="POST" action="{{ route('password.confirm') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="password" class="form-label text-muted small fw-bold text-uppercase">{{ __('Password Saat Ini') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-primary"><i class="bi bi-shield-lock-fill"></i></span>
                                <input id="password" type="password" class="form-control border-start-0 bg-light ps-1 @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••" autofocus>
                            </div>
                            @error('password')
                                <span class="invalid-feedback d-block small mt-1" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary py-2 fw-bold rounded-3 shadow-sm">
                                {{ __('KONFIRMASI PASSWORD') }} <i class="bi bi-arrow-right-circle-fill ms-2"></i>
                            </button>
                        </div>

                        @if (Route::has('password.request'))
                            <div class="text-center mt-3">
                                <a class="text-decoration-none small text-muted" href="{{ route('password.request') }}">
                                    {{ __('Lupa Password Anda?') }}
                                </a>
                            </div>
                        @endif

                    </form>
                </div>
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