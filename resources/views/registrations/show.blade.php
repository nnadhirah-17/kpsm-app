@extends('layouts.app')

@section('content')
<div class="container">
    
    <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
        <div>
            <h2 class="fw-bold text-dark">Detail Pemeriksaan</h2>
            <p class="text-muted mb-0">Lihat hasil diagnosa, resep, dan rincian biaya.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('registrations.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button onclick="window.print()" class="btn btn-primary">
                <i class="bi bi-printer-fill me-2"></i> Cetak Kwitansi
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-5">
            
            <div class="row border-bottom pb-4 mb-4 align-items-center">
                <div class="col-md-8">
                    <h3 class="fw-bold text-primary">KPSM An-Nur</h3> <p class="text-muted mb-0 small">Jl. Letjen. Jamin Ginting Km. 11, Paya Bundung/ Jl. Setia Budi, Ujung Simpang Selayang, 20135, Kota Medan</p>
                    <p class="text-muted small">Telp: (+62) 821 6000 8001 | Email: info@gmail.com</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <h5 class="fw-bold text-secondary">#REG-{{ $registration->id }}</h5>
                    <p class="text-muted mb-0">{{ \Carbon\Carbon::parse($registration->created_at)->translatedFormat('d F Y') }}</p>
                    <span class="badge {{ $registration->status == 'done' ? 'bg-success' : 'bg-warning' }} rounded-pill">
                        {{ strtoupper($registration->status) }}
                    </span>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-uppercase text-muted fw-bold small ls-1">Data Pasien</h6>
                    <div class="p-3 bg-light rounded">
                        <table class="table table-borderless table-sm mb-0">
                            <tr>
                                <td width="30%" class="text-muted">Nama</td>
                                <td class="fw-bold">: {{ $registration->patient->name }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">NIK</td>
                                <td>: {{ $registration->patient->nik }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Keluhan</td>
                                <td>: {{ $registration->complaint }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="col-md-6 mt-3 mt-md-0">
                    <h6 class="text-uppercase text-muted fw-bold small ls-1">Dokter Pemeriksa</h6>
                    <div class="p-3 bg-light rounded">
                        <table class="table table-borderless table-sm mb-0">
                            <tr>
                                <td width="30%" class="text-muted">Nama</td>
                                <td class="fw-bold">: {{ $registration->doctor->name }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Spesialis</td>
                                <td>: {{ $registration->doctor->specialist }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            @if($registration->medicalRecord)
                <div class="mb-5">
                    <h5 class="fw-bold border-bottom pb-2 mb-3">Hasil Pemeriksaan</h5>
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <strong class="text-dark">Diagnosa Medis:</strong>
                            <p class="text-muted">{{ $registration->medicalRecord->diagnosis }}</p>
                        </div>
                        <div class="col-md-12">
                            <strong class="text-dark">Tindakan / Catatan:</strong>
                            <p class="text-muted">{{ $registration->medicalRecord->action ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold border-bottom pb-2 mb-3">Rincian Biaya & Obat</h5>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-dark text-white">
                                <tr>
                                    <th>Item / Nama Obat</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Harga Satuan</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($registration->medicalRecord->medicines as $medicine)
                                <tr>
                                    <td>
                                        <span class="fw-bold">{{ $medicine->name }}</span>
                                        <br>
                                        <small class="text-muted fst-italic">Aturan: {{ $medicine->pivot->instruction ?? '-' }}</small>
                                    </td>
                                    <td class="text-center">{{ $medicine->pivot->qty }}</td>
                                    <td class="text-end">Rp {{ number_format($medicine->pivot->price_at_transaction, 0, ',', '.') }}</td>
                                    <td class="text-end fw-bold">
                                        Rp {{ number_format($medicine->pivot->qty * $medicine->pivot->price_at_transaction, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @endforeach

                                @php
                                    $totalObat = 0;
                                    foreach($registration->medicalRecord->medicines as $m) {
                                        $totalObat += ($m->pivot->qty * $m->pivot->price_at_transaction);
                                    }
                                    $biayaJasa = $registration->medicalRecord->total_cost - $totalObat;
                                @endphp
                                
                                <tr>
                                    <td>Jasa Dokter & Klinik</td>
                                    <td class="text-center">1</td>
                                    <td class="text-end">Rp {{ number_format($biayaJasa, 0, ',', '.') }}</td>
                                    <td class="text-end fw-bold">Rp {{ number_format($biayaJasa, 0, ',', '.') }}</td>
                                </tr>

                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold fs-5 pt-3">TOTAL TAGIHAN</td>
                                    <td class="text-end fw-bold fs-5 text-primary pt-3">
                                        Rp {{ number_format($registration->medicalRecord->total_cost, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            @else
                <div class="alert alert-warning text-center">
                    <i class="bi bi-hourglass-split me-2"></i> Hasil pemeriksaan belum diinput oleh dokter.
                </div>
            @endif

            <div class="row mt-5 pt-5">
                <div class="col-md-6 text-center text-md-start">
                    <p class="small text-muted mb-0">Terima kasih atas kepercayaan Anda.</p>
                    <p class="small text-muted">Semoga lekas sembuh.</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-4 mt-md-0">
                    <p class="mb-5">Hormat Kami,</p>
                    <p class="fw-bold mb-0">Admin Klinik</p>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
@media print {
    /* Sembunyikan elemen navigasi, tombol, dll saat print */
    .d-print-none, header, nav, footer {
        display: none !important;
    }
    /* Paksa background color tercetak (untuk header tabel, dll) */
    body {
        -webkit-print-color-adjust: exact; 
        print-color-adjust: exact;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@endsection