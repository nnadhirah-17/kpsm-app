@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Data Pasien</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small fw-bold">Nama Pasien</label>
                        <p class="fw-bold text-dark fs-5">{{ $registration->patient->name }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small fw-bold">NIK</label>
                        <p class="mb-0">{{ $registration->patient->nik }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small fw-bold">Keluhan Utama</label>
                        <div class="alert alert-warning border-0 text-dark">
                            "{{ $registration->complaint }}"
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small fw-bold">Dokter Pemeriksa</label>
                        <p class="mb-0">{{ $registration->doctor->name }}</p>
                    </div>
                </div>
            </div>
            
            <div class="d-grid mt-3">
                <a href="{{ route('registrations.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Antrian
                </a>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm border-top border-success border-3">
                <div class="card-header bg-white">
                    <h5 class="mb-0 text-success fw-bold"><i class="bi bi-file-medical me-2"></i>Form Pemeriksaan Medis</h5>
                </div>
                <div class="card-body p-4">

                    <form action="{{ route('registrations.update', $registration->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">A. Hasil Pemeriksaan</h6>
                        
                        <div class="mb-3">
                            <label for="diagnosis" class="form-label fw-bold">Diagnosa Dokter <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('diagnosis') is-invalid @enderror" 
                                      id="diagnosis" name="diagnosis" rows="3" required 
                                      placeholder="Tulis hasil diagnosa penyakit pasien...">{{ old('diagnosis', $registration->medicalRecord->diagnosis ?? '') }}</textarea>
                            @error('diagnosis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="action" class="form-label fw-bold">Tindakan / Catatan Tambahan (Opsional)</label>
                            <textarea class="form-control" id="action" name="action" rows="2" 
                                      placeholder="Contoh: Dilakukan jahit luka, atau saran istirahat.">{{ old('action', $registration->medicalRecord->action ?? '') }}</textarea>
                        </div>

                        <h6 class="fw-bold text-dark mt-5 mb-3 border-bottom pb-2 d-flex justify-content-between align-items-center">
                            <span>B. Resep Obat</span>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addMedicineRow()">
                                <i class="bi bi-plus-lg"></i> Tambah Obat
                            </button>
                        </h6>

                        <div class="table-responsive bg-light p-3 rounded mb-3">
                            <table class="table table-borderless mb-0" id="medicineTable">
                                <thead>
                                    <tr class="text-muted small">
                                        <th width="50%">Nama Obat</th>
                                        <th width="20%">Jumlah</th>
                                        <th width="25%">Aturan Pakai</th>
                                        <th width="5%"></th>
                                    </tr>
                                </thead>
                                <tbody id="medicineTableBody">
                                    @if(isset($registration->medicalRecord) && $registration->medicalRecord->medicines->count() > 0)
                                        @foreach($registration->medicalRecord->medicines as $index => $med)
                                        <tr>
                                            <td>
                                                <select name="medicines[{{ $index }}][id]" class="form-select form-select-sm" required>
                                                    <option value="{{ $med->id }}">{{ $med->name }} (Stok: {{ $med->stock + $med->pivot->qty }})</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="medicines[{{ $index }}][quantity]" class="form-control form-control-sm" value="{{ $med->pivot->qty }}" min="1" required>
                                            </td>
                                            <td>
                                                <input type="text" name="medicines[{{ $index }}][instruction]" class="form-control form-control-sm" value="{{ $med->pivot->instruction ?? '-' }}" placeholder="3x1">
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)"><i class="bi bi-trash"></i></button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                            
                            <p id="noMedicineText" class="text-center text-muted small my-2 fst-italic {{ (isset($registration->medicalRecord) && $registration->medicalRecord->medicines->count() > 0) ? 'd-none' : '' }}">
                                Belum ada obat yang diresepkan. Klik "Tambah Obat" jika perlu.
                            </p>
                        </div>

                        <h6 class="fw-bold text-dark mt-4 mb-3 border-bottom pb-2">C. Total Biaya</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="total_cost" class="form-label fw-bold">Total Tagihan (Rp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" 
                                           class="form-control fw-bold text-end" 
                                           id="total_cost" 
                                           name="total_cost" 
                                           value="{{ old('total_cost', $registration->medicalRecord->total_cost ?? '0') }}" 
                                           required>
                                </div>
                                <div class="form-text small">Masukkan total biaya jasa + obat.</div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-5">
                            <button type="submit" class="btn btn-success py-2 fw-bold shadow-sm">
                                <i class="bi bi-check-circle-fill me-2"></i> SIMPAN & SELESAI
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let medicineIndex = {{ isset($registration->medicalRecord) ? $registration->medicalRecord->medicines->count() : 0 }};

    function addMedicineRow() {
        const tableBody = document.getElementById('medicineTableBody');
        const noMedicineText = document.getElementById('noMedicineText');
        
        // Sembunyikan pesan kosong
        noMedicineText.classList.add('d-none');

        const row = document.createElement('tr');
        row.innerHTML = `
            <td>
                <select name="medicines[${medicineIndex}][id]" class="form-select form-select-sm" required>
                    <option value="" selected disabled>- Pilih Obat -</option>
                    @foreach($medicines as $medicine)
                        <option value="{{ $medicine->id }}" {{ $medicine->stock <= 0 ? 'disabled' : '' }}>
                            {{ $medicine->name }} (Stok: {{ $medicine->stock }})
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="medicines[${medicineIndex}][quantity]" class="form-control form-control-sm" placeholder="Jml" min="1" required>
            </td>
            <td>
                <input type="text" name="medicines[${medicineIndex}][instruction]" class="form-control form-control-sm" placeholder="Cth: 3x1 Sesudah Makan" required>
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-danger text-white" onclick="removeRow(this)">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;

        tableBody.appendChild(row);
        medicineIndex++;
    }

    function removeRow(button) {
        const row = button.closest('tr');
        row.remove();

        // Cek jika tabel kosong, tampilkan pesan lagi
        const tableBody = document.getElementById('medicineTableBody');
        if (tableBody.children.length === 0) {
            document.getElementById('noMedicineText').classList.remove('d-none');
        }
    }
</script>
@endsection