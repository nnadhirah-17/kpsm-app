@extends('layouts.app')

@section('content')
<style>
    .hero-section {
        background-color: #fff;
        border-radius: 20px;
        padding: 60px 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        margin-bottom: 40px;
    }
    .feature-icon {
        width: 60px;
        height: 60px;
        background-color: #ebf5ff; /* Biru muda */
        color: #0d6efd; /* Biru Bootstrap */
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 20px;
    }
    .card-hover:hover {
        transform: translateY(-5px);
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
</style>

<div class="container">
    
    <div class="row align-items-center hero-section">
        <div class="col-lg-6 order-2 order-lg-1">
            <span class="badge bg-primary bg-opacity-10 text-primary mb-2 px-3 py-2 rounded-pill">
                Sistem Manajemen Klinik v1.0
            </span>
            <h1 class="display-4 fw-bold text-dark mb-3">KPSM An-Nur <br>Pesantren Ar-Raudlatul Hasanah</h1>
            <p class="lead text-muted mb-4">
                Sistem informasi terintegrasi untuk manajemen pendaftaran pasien, rekam medis dokter, dan pengelolaan stok obat secara efisien.
            </p>
            
            <div class="d-flex gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/home') }}" class="btn btn-primary btn-lg px-4 rounded-pill shadow-sm">
                            <i class="bi bi-speedometer2 me-2"></i> Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4 rounded-pill shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Login Petugas
                        </a>
                    @endauth
                @endif
            </div>
        </div>
        
        <div class="col-lg-6 order-1 order-lg-2 text-center mb-4 mb-lg-0">
            <img src="https://img.freepik.com/free-vector/health-professional-team-concept-illustration_114360-1618.jpg?w=740" 
                 alt="Ilustrasi Klinik" 
                 class="img-fluid rounded-4" 
                 style="max-height: 350px;">
            </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-12 text-center mb-3">
            <h3 class="fw-bold">Modul Sistem</h3>
            <p class="text-muted">Fitur utama yang tersedia dalam aplikasi</p>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-3 card-hover">
                <div class="card-body">
                    <div class="feature-icon">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>
                    <h5 class="card-title fw-bold">Pendaftaran Pasien</h5>
                    <p class="card-text text-muted small">
                        Kelola antrian pasien, pendaftaran pasien baru, dan pencarian data pasien dengan nomor NIK.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-3 card-hover">
                <div class="card-body">
                    <div class="feature-icon text-success bg-success bg-opacity-10">
                        <i class="bi bi-heart-pulse-fill"></i>
                    </div>
                    <h5 class="card-title fw-bold">Pemeriksaan Dokter</h5>
                    <p class="card-text text-muted small">
                        Input hasil diagnosa, tindakan medis, dan riwayat kesehatan pasien secara digital (Rekam Medis).
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-3 card-hover">
                <div class="card-body">
                    <div class="feature-icon text-warning bg-warning bg-opacity-10">
                        <i class="bi bi-capsule"></i>
                    </div>
                    <h5 class="card-title fw-bold">Farmasi & Obat</h5>
                    <p class="card-text text-muted small">
                        Manajemen stok obat, harga obat, dan pemrosesan resep obat dari hasil pemeriksaan dokter.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center py-4 border-top">
        <small class="text-muted">
            &copy; {{ date('Y') }} {{ config('app.name', 'Klinik') }}. All rights reserved.<br>
            Sistem Informasi Klinik
        </small>
    </div>
</div>
@endsection