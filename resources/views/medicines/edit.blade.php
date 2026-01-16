@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark">Edit Data Obat</h2>
                    <p class="text-muted mb-0">Perbarui informasi harga atau stok obat.</p>
                </div>
                <a href="{{ route('medicines.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card border-0 shadow-sm border-top border-success border-3">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-success fw-bold">
                        <i class="bi bi-pencil-square me-2"></i>Edit Obat: {{ $medicine->name }}
                    </h5>
                </div>
                <div class="card-body p-4">
                    
                    <form action="{{ route('medicines.update', $medicine->id) }}" method="POST">
                        @csrf
                        @method('PUT') <div class="row">
                            <div class="col-md-7 mb-3">
                                <label for="name" class="form-label fw-bold">Nama Obat <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', $medicine->name) }}" 
                                       placeholder="Contoh: Paracetamol 500mg"
                                       required>
                                
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-5 mb-3">
                                <label for="price" class="form-label fw-bold">Harga Satuan (Rp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">Rp</span>
                                    <input type="number" 
                                           class="form-control @error('price') is-invalid @enderror" 
                                           id="price" 
                                           name="price" 
                                           value="{{ old('price', $medicine->price) }}" 
                                           placeholder="0"
                                           min="0"
                                           required>
                                </div>
                                <div class="form-text text-muted small">Update harga jika ada kenaikan.</div>
                                
                                @error('price')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="stock" class="form-label fw-bold">Stok Saat Ini <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control @error('stock') is-invalid @enderror" 
                                       id="stock" 
                                       name="stock" 
                                       value="{{ old('stock', $medicine->stock) }}" 
                                       placeholder="0"
                                       min="0"
                                       required>
                                <div class="form-text text-muted small">Sesuaikan dengan fisik barang.</div>
                                
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <button type="reset" class="btn btn-light border">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection