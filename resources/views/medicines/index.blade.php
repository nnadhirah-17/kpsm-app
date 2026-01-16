@extends('layouts.app')

@section('content')
<div class="container">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Data Obat & Stok</h2>
            <p class="text-muted mb-0">Kelola inventaris obat dan harga satuan.</p>
        </div>
        <a href="{{ route('medicines.create') }}" class="btn btn-success shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Obat Baru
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
            
            <form action="{{ route('medicines.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" 
                           class="form-control border-start-0 ps-0" 
                           name="search" 
                           placeholder="Cari nama obat atau deskripsi..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-outline-success" type="submit">Cari</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th>Nama Obat</th>
                            <th>Harga Satuan</th>
                            <th class="text-center">Sisa Stok</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($medicines as $key => $medicine)
                        <tr>
                            <td class="text-center">
                                {{ ($medicines->currentPage() - 1) * $medicines->perPage() + $key + 1 }}
                            </td>
                            
                            <td>
                                <div class="fw-bold text-dark">{{ $medicine->name }}</div>
                                <small class="text-muted fst-italic">
                                    {{ Str::limit($medicine->description, 50) }}
                                </small>
                            </td>

                            <td class="fw-bold text-success">
                                {{ $medicine->price_rp }}
                            </td>

                            <td class="text-center fw-bold">
                                {{ $medicine->stock }}
                            </td>

                            <td class="text-center">
                                {!! $medicine->stock_status !!}
                            </td>

                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('medicines.edit', $medicine->id) }}" class="btn btn-sm btn-outline-warning" title="Edit Stok/Harga">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    
                                    <form action="{{ route('medicines.destroy', $medicine->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data obat {{ $medicine->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Obat">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-box-seam fs-1 d-block mb-2"></i>
                                <h5>Data obat kosong.</h5>
                                <p class="small">Belum ada obat yang terdaftar di sistem.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $medicines->links() }}
            </div>
            
        </div>
    </div>
</div>
@endsection