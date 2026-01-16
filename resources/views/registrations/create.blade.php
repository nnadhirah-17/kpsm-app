@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark">Pendaftaran Pasien Baru</h2>
                    <p class="text-muted mb-0">Masukkan data pasien ke dalam antrian pemeriksaan.</p>
                </div>
                <a href="{{ route('registrations.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card border-0 shadow-sm border-top border-primary border-3">
                <div class="card-body p-4">
                    
                    <form action="{{ route('registrations.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="patient_id" class="form-label fw-bold">Pilih Pasien <span class="text-danger">*</span></label>
                            
                            <div class="input-group">
                                <select class="form-select @error('patient_id') is-invalid @enderror" id="patient_id" name="patient_id">
                                    <option value="" selected disabled>-- Cari Nama Pasien --</option>
                                    @foreach($patients as $patient)
                                        <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                            {{ $patient->name }} - (NIK: {{ $patient->nik }})
                                        </option>
                                    @endforeach
                                </select>
                                <a href="{{ route('patients.create') }}" class="btn btn-outline-primary" title="Tambah Pasien Baru">
                                    <i class="bi bi-person-plus"></i> Baru
                                </a>
                            </div>
                            
                            @error('patient_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-muted small">
                                Pasien belum ada di list? Klik tombol "Baru" di sebelah kanan.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="doctor_id" class="form-label fw-bold">Dokter Tujuan <span class="text-danger">*</span></label>
                            <select class="form-select @error('doctor_id') is-invalid @enderror" id="doctor_id" name="doctor_id">
                                <option value="" selected disabled>-- Pilih Dokter --</option>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                        {{ $doctor->name }} - Spesialis {{ $doctor->specialist }}
                                    </option>
                                @endforeach
                            </select>
                            
                            @error('doctor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="complaint" class="form-label fw-bold">Keluhan Pasien <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('complaint') is-invalid @enderror" 
                                      id="complaint" 
                                      name="complaint" 
                                      rows="3" 
                                      placeholder="Contoh: Demam tinggi sejak 2 hari lalu, pusing, mual."
                                      required>{{ old('complaint') }}</textarea>
                            
                            @error('complaint')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary py-2 fw-bold">
                                <i class="bi bi-ticket-perforated me-2"></i> Daftar Antrian
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection