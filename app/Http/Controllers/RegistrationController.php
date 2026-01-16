<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\MedicalRecord; 
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Menampilkan daftar antrian
    public function index(Request $request)
    {
        $query = Registration::with(['patient', 'doctor']);

        if ($request->has('date') && $request->date != '') {
            $query->whereDate('date', $request->date);
        } else {
            $query->whereDate('date', now());
        }

        $registrations = $query->orderByRaw("FIELD(status, 'waiting', 'processed', 'done')")
                               ->orderBy('created_at', 'asc')
                               ->paginate(10);

        return view('registrations.index', compact('registrations'));
    }

    // Form Pendaftaran Pasien Baru
    public function create()
    {
        $patients = Patient::orderBy('name')->get();
        $doctors = Doctor::orderBy('name')->get();
        
        return view('registrations.create', compact('patients', 'doctors'));
    }

    // Simpan Pendaftaran (Masuk Antrian)
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id'  => 'required|exists:doctors,id',
            'complaint'  => 'required|string',
        ]);

        Registration::create([
            'user_id'    => Auth::id(),
            'patient_id' => $request->patient_id,
            'doctor_id'  => $request->doctor_id,
            'complaint'  => $request->complaint,
            'date'       => now(),
            'status'     => 'waiting',
        ]);

        return redirect()->route('registrations.index')
                         ->with('success', 'Pasien berhasil didaftarkan ke antrian.');
    }

    // Halaman Pemeriksaan Dokter (Edit)
    public function edit($id)
    {
        $registration = Registration::with(['medicalRecord.medicines', 'patient'])->findOrFail($id);

        if($registration->status == 'waiting') {
            $registration->update(['status' => 'processed']);
        }

        $medicines = Medicine::where('stock', '>', 0)->get();

        return view('registrations.edit', compact('registration', 'medicines'));
    }

    // PROSES SIMPAN PEMERIKSAAN (Medical Record & Obat)
    public function update(Request $request, $id)
    {
        $registration = Registration::findOrFail($id);

        $request->validate([
            'diagnosis'  => 'required|string',
            'action'     => 'nullable|string',
            'total_cost' => 'required|numeric|min:0',

            'medicines'              => 'nullable|array', 
            'medicines.*.id'         => 'required|exists:medicines,id',
            'medicines.*.quantity'   => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request, $registration) {

                // 1. Simpan Data ke Tabel 'medical_records'
                $medicalRecord = MedicalRecord::updateOrCreate(
                    ['registration_id' => $registration->id],
                    [
                        'diagnosis'  => $request->diagnosis,
                        'action'     => $request->action,
                        'total_cost' => $request->total_cost
                    ]
                );

                // 2. Update Status Pendaftaran jadi 'Done'
                $registration->update(['status' => 'done']);

                // 3. Proses Obat (Pivot Table medical_record_medicines)
                if ($request->has('medicines')) {
                    
                    // Reset obat lama jika ada (untuk mencegah double stock deduction saat edit ulang)
                    $medicalRecord->medicines()->detach(); 

                    foreach ($request->medicines as $item) {
                        $medicine = Medicine::findOrFail($item['id']);

                        // Cek Stok
                        if ($medicine->stock < $item['quantity']) {
                            throw new \Exception("Stok obat {$medicine->name} tidak mencukupi. Sisa: {$medicine->stock}");
                        }

                        // Kurangi Stok
                        $medicine->decrement('stock', $item['quantity']);

                        // Simpan ke Table (medical_record_medicines)
                        $medicalRecord->medicines()->attach($item['id'], [
                            'qty' => $item['quantity'],
                            'price_at_transaction' => $medicine->price // Simpan harga saat transaksi terjadi
                        ]);
                    }
                }
            });

            return redirect()->route('registrations.index')
                             ->with('success', 'Pemeriksaan selesai. Rekam medis disimpan & stok obat terupdate.');

        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    // Detail Pendaftaran & Hasil (Kwitansi/Resep)
    public function show($id)
    {
        $registration = Registration::with(['patient', 'doctor', 'medicalRecord.medicines'])->findOrFail($id);
        
        return view('registrations.show', compact('registration'));
    }

    // Batal / Hapus Pendaftaran
    public function destroy($id)
    {
        $registration = Registration::findOrFail($id);

        if ($registration->status == 'done') {
             return back()->with('error', 'Data yang sudah selesai diperiksa tidak dapat dihapus.');
        }

        $registration->delete();

        return redirect()->route('registrations.index')
                         ->with('success', 'Data pendaftaran dihapus.');
    }
}