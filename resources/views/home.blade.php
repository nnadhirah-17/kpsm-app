@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Dashboard Klinik</h2>
            <p class="text-muted mb-0">Selamat datang, {{ Auth::user()->name }}! Berikut ringkasan hari ini.</p>
        </div>
        <div class="text-end">
            <span class="badge bg-light text-dark border p-2">
                <i class="bi bi-calendar-event me-1"></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </span>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Total Pasien</p>
                            <h3 class="fw-bold mb-0">{{ $total_patients ?? 0 }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
                            <i class="bi bi-people-fill fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Dokter Tersedia</p>
                            <h3 class="fw-bold mb-0">{{ $total_doctors ?? 0 }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle">
                            <i class="bi bi-person-badge-fill fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Antrian Hari Ini</p>
                            <h3 class="fw-bold mb-0">{{ $today_registrations ?? 0 }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle">
                            <i class="bi bi-clipboard-check-fill fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-4 border-danger">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-1">Jenis Obat</p>
                            <h3 class="fw-bold mb-0">{{ $total_medicines ?? 0 }}</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-circle">
                            <i class="bi bi-capsule fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-list-task me-2"></i>Antrian Pasien Hari Ini</h5>
                    <a href="{{ url('/registrations/create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Daftar Baru
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted">
                                <tr>
                                    <th class="ps-4">No</th>
                                    <th>Nama Pasien</th>
                                    <th>Dokter</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($todays_list as $key => $item)
                                <tr>
                                    <td class="ps-4">{{ $key + 1 }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $item->patient->name }}</div>
                                        <small class="text-muted">{{ $item->patient->nik }}</small>
                                    </td>
                                    <td>{{ $item->doctor->name }}</td>
                                    <td>
                                        @if($item->status == 'waiting')
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                        @elseif($item->status == 'processed')
                                            <span class="badge bg-info">Diperiksa</span>
                                        @else
                                            <span class="badge bg-success">Selesai</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ url('/registrations/'.$item->id) }}" class="btn btn-sm btn-outline-primary">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada pasien yang mendaftar hari ini.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Menu Cepat</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ url('/patients/create') }}" class="btn btn-outline-secondary text-start">
                            <i class="bi bi-person-plus-fill me-2 text-primary"></i> Tambah Pasien Baru
                        </a>
                        <a href="{{ url('/medicines') }}" class="btn btn-outline-secondary text-start">
                            <i class="bi bi-box-seam me-2 text-success"></i> Cek Stok Obat
                        </a>
                        <a href="{{ url('/doctors') }}" class="btn btn-outline-secondary text-start">
                            <i class="bi bi-person-badge me-2 text-info"></i> Jadwal Dokter
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection