@extends('layouts.app')

@section('content')
<div class="container">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Data Dokter dan Perawat</h2>
            <p class="text-muted mb-0">Kelola data dokter dan Perawat.</p>
        </div>
        <a href="{{ route('doctors.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Dokter atau Perawat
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
            
            <form action="{{ route('doctors.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" 
                           class="form-control border-start-0 ps-0" 
                           name="search" 
                           placeholder="Cari nama dokter atau perawat..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-outline-primary" type="submit">Cari</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th>Nama</th>
                            <th>Spesialis</th>
                            <th>No. Telepon</th>
                            <th>Alamat</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($doctors as $key => $doctor)
                        <tr>
                            <td class="text-center">
                                {{ ($doctors->currentPage() - 1) * $doctors->perPage() + $key + 1 }}
                            </td>
                            
                            <td class="fw-bold text-dark">
                                {{ $doctor->name }}
                            </td>

                            <td>
                                <span class="badge bg-info text-dark rounded-pill px-3">
                                    {{ $doctor->specialist }}
                                </span>
                            </td>

                            <td>{{ $doctor->phone }}</td>

                            <td class="text-muted small">
                                {{ Str::limit($doctor->address, 30) }}
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    
                                    <a href="{{ route('doctors.edit', $doctor->id) }}" class="btn btn-sm btn-outline-warning" title="Edit Data">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    
                                    <form action="{{ route('doctors.destroy', $doctor->id) }}" method="POST" onsubmit="return confirm('Hapus data dr. {{ $doctor->name }}?');">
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
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-person-x fs-1 d-block mb-2"></i>
                                <h5>Data dokter dan Perawat kosong.</h5>
                                <p class="small">Belum ada dokter dan Perawat yang terdaftar di sistem.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $doctors->links() }}
            </div>
            
        </div>
    </div>
</div>
@endsection