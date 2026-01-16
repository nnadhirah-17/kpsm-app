@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark">Edit Data Dokter/Perawat</h2>
                    <p class="text-muted mb-0">Perbarui informasi profil dan spesialisasi dokter/Perawat.</p>
                </div>
                <a href="{{ route('doctors.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card border-0 shadow-sm border-top border-warning border-3">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-warning fw-bold">
                        <i class="bi bi-pencil-square me-2"></i>Edit: {{ $doctor->name }}
                    </h5>
                </div>
                <div class="card-body p-4">
                    
                    <form action="{{ route('doctors.update', $doctor->id) }}" method="POST">
                        @csrf
                        @method('PUT') <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-bold">Nama <span class="text-danger">*</span></label>
                                <input type="text" 
                                    class="form-control @error('name') is-invalid @enderror" 
                                    id="name" 
                                    name="name" 
                                    value="{{ old('name', $doctor->name) }}" 
                                    placeholder="Contoh: dr. Budi Santoso"
                                    required>
                                
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="specialist" class="form-label fw-bold">Spesialis <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('specialist') is-invalid @enderror" 
                                       id="specialist" 
                                       name="specialist" 
                                       value="{{ old('specialist', $doctor->specialist) }}" 
                                       placeholder="Contoh: Umum, Gigi, Kandungan"
                                       required>
                                
                                @error('specialist')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-bold">Nomor Telepon / WA</label>
                            <input type="number" 
                                   class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone', $doctor->phone) }}" 
                                   placeholder="08123456789">
                            
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" 
                                      name="address" 
                                      rows="3" 
                                      placeholder="Alamat domisili dokter">{{ old('address', $doctor->address) }}</textarea>
                            
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-light border">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-warning px-4 text-dark">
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