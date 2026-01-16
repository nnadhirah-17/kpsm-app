@extends('layouts.app')

@section('content')
<div class="container">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Antrian & Pendaftaran</h2>
            <p class="text-muted mb-0">Kelola antrian pasien dan status pemeriksaan medis.</p>
        </div>
        <a href="{{ route('registrations.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-person-plus-fill me-2"></i> Daftar Pasien Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            
            <form action="{{ route('registrations.index') }}" method="GET" class="mb-4">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label for="date" class="form-label fw-bold small text-muted">Filter Tanggal</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-calendar-event"></i></span>
                            <input type="date" 
                                   class="form-control" 
                                   name="date" 
                                   value="{{ request('date', now()->format('Y-m-d')) }}" 
                                   onchange="this.form.submit()">
                        </div>
                    </div>
                    <div class="col-md-8 text-end">
                        <span class="text-muted small fst-italic">
                            *Menampilkan data tanggal: {{ \Carbon\Carbon::parse(request('date', now()))->translatedFormat('d F Y') }}
                        </span>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th>Waktu Daftar</th>
                            <th>Nama Pasien</th>
                            <th>Dokter Tujuan</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $key => $registration)
                        <tr>
                            <td class="text-center fw-bold">
                                {{ ($registrations->currentPage() - 1) * $registrations->perPage() + $key + 1 }}
                            </td>
                            
                            <td>
                                <span class="d-block fw-bold text-dark fs-5">
                                    {{ \Carbon\Carbon::parse($registration->created_at)->format('H:i') }}
                                </span>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($registration->date)->format('d/m/Y') }}
                                </small>
                            </td>

                            <td>
                                <div class="fw-bold">{{ $registration->patient->name ?? 'Data Terhapus' }}</div>
                                <small class="text-muted text-truncate" style="max-width: 200px; display:block;">
                                    Keluhan: {{ $registration->complaint }}
                                </small>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle bg-light text-primary me-2 rounded-circle d-flex justify-content-center align-items-center" style="width:30px; height:30px;">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <span>{{ $registration->doctor->name ?? 'Dokter n/a' }}</span>
                                </div>
                            </td>

                            <td class="text-center">
                                @if($registration->status == 'waiting')
                                    <span class="badge bg-warning text-dark rounded-pill">
                                        <i class="bi bi-hourglass-split me-1"></i> Antrian
                                    </span>
                                @elseif($registration->status == 'processed')
                                    <span class="badge bg-info text-dark rounded-pill">
                                        <i class="bi bi-stethoscope me-1"></i> Diperiksa
                                    </span>
                                @elseif($registration->status == 'done')
                                    <span class="badge bg-success rounded-pill">
                                        <i class="bi bi-check-circle-fill me-1"></i> Selesai
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    
                                    @if($registration->status != 'done')
                                        <a href="{{ route('registrations.edit', $registration->id) }}" class="btn btn-sm btn-primary" title="Proses Pemeriksaan">
                                            <i class="bi bi-stethoscope"></i> Periksa
                                        </a>
                                    @else
                                    <a href="{{ route('registrations.show', $registration->id) }}" class="btn btn-sm btn-outline-secondary" title="Lihat Hasil">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    @endif
                                    
                                    @if($registration->status != 'done')
                                    <form action="{{ route('registrations.destroy', $registration->id) }}" method="POST" onsubmit="return confirm('Batalkan pendaftaran pasien ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Batalkan">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-clipboard-x fs-1 d-block mb-3"></i>
                                    <h5>Tidak ada antrian pada tanggal ini.</h5>
                                    <p class="small mb-0">Silakan pilih tanggal lain atau tambah pendaftaran baru.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <small class="text-muted">
                    Menampilkan {{ $registrations->count() }} dari {{ $registrations->total() }} data
                </small>
                <div>
                    {{ $registrations->withQueryString()->links() }}
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection