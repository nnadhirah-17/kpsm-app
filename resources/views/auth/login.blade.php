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
                     style="max-height: 100px; /* Atur tinggi maksimal logo agar tidak terlalu besar */">
                     
                <h4 class="mt-3 fw-bold text-dark">Sistem Informasi KPSM An-Nur</h4>
                <p class="text-muted small">Silakan login untuk akses rekam medis</p>
            </div>
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-primary py-2 border-0"></div>

                <div class="card-body p-4">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label text-muted small fw-bold text-uppercase">{{ __('Alamat Email') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-primary"><i class="bi bi-envelope-fill"></i></span>
                                <input id="email" type="email" class="form-control border-start-0 bg-light ps-1 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="name@gmail.com">
                            </div>
                            @error('email')
                                <span class="invalid-feedback d-block small" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label text-muted small fw-bold text-uppercase">{{ __('Password') }}</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-primary"><i class="bi bi-lock-fill"></i></span>
                                <input id="password" type="password" class="form-control border-start-0 bg-light ps-1 @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">
                            </div>
                            @error('password')
                                <span class="invalid-feedback d-block small" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-muted" for="remember">
                                    {{ __('Ingat Saya') }}
                                </label>
                            </div>
                            @if (Route::has('password.request'))
                                <a class="text-decoration-none small" href="{{ route('password.request') }}">
                                    {{ __('Lupa Sandi?') }}
                                </a>
                            @endif
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary py-2 fw-bold rounded-3 shadow-sm">
                                {{ __('MASUK APLIKASI') }} <i class="bi bi-box-arrow-in-right ms-2"></i>
                            </button>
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
    /* Style tambahan */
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
    /* Efek hover sedikit naik pada card */
    .card:hover {
        transform: translateY(-5px);
        transition: all 0.3s ease;
    }
</style>
@endsection