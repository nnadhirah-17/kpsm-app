@extends('layouts.app')

@section('content')
<div class="container">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Data Pasien</h2>
            <p class="text-muted mb-0">Kelola data pasien terdaftar.</p>
        </div>
        <a href="{{ route('patients.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Pasien
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            
            <form action="{{ route('patients.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" 
                           class="form-control border-start-0 ps-0" 
                           name="search" 
                           placeholder="Cari berdasarkan Nama atau NIK..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-outline-primary" type="submit">Cari</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th>NIK</th>
                            <th>Nama Lengkap</th>
                            <th class="text-center">Gender</th>
                            <th>Umur</th>
                            <th>Alamat</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($patients as $key => $patient)
                        <tr>
                            <td class="text-center">
                                {{ ($patients->currentPage() - 1) * $patients->perPage() + $key + 1 }}
                            </td>
                            
                            <td class="fw-bold text-primary">{{ $patient->nik }}</td>
                            
                            <td>
                                <div class="fw-bold">{{ $patient->name }}</div>
                                <small class="text-muted">
                                    <i class="bi bi-telephone me-1"></i> {{ $patient->phone ?? '-' }}
                                </small>
                            </td>

                            <td class="text-center">
                                @if($patient->gender == 'L')
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info rounded-pill">L</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill">P</span>
                                @endif
                            </td>

                            <td>
                                {{ $patient->age }} Tahun
                            </td>

                            <td class="text-muted small">
                                {{ Str::limit($patient->address, 30) }}
                            </td>

                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-sm btn-outline-warning" title="Edit Data">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    
                                    <form action="{{ route('patients.destroy', $patient->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pasien {{ $patient->name }}? Data riwayat berobat juga akan ikut terhapus!');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Data">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="mb-2"><i class="bi bi-emoji-frown fs-1"></i></div>
                                <h5>Data pasien tidak ditemukan.</h5>
                                <p class="small">Silakan tambahkan data baru atau cari dengan kata kunci lain.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $patients->links() }}
            </div>
            
        </div>
    </div>
</div>
@endsection