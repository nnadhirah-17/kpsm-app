<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Patient::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $patients = $query->orderBy('created_at', 'desc')->paginate(10);

        $patients->appends(['search' => $request->search]);

        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nik'        => 'required|numeric|digits:16|unique:patients,nik',
            'name'       => 'required|string|max:255',
            'birth_date' => 'required|date',
            'gender'     => 'required|in:L,P',
            'address'    => 'nullable|string',
            'phone'      => 'nullable|numeric',
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.unique'   => 'NIK ini sudah terdaftar di sistem.',
            'nik.digits'   => 'NIK harus berjumlah 16 digit.',
        ]);

        // 2. Simpan Data
        Patient::create($request->all());

        // 3. Redirect kembali ke Index dengan pesan sukses
        return redirect()->route('patients.index')
                         ->with('success', 'Pasien baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        // 1. Validasi Input
        $request->validate([
            'nik'        => 'required|numeric|digits:16|unique:patients,nik,'.$id, 
            'name'       => 'required|string|max:255',
            'birth_date' => 'required|date',
            'gender'     => 'required|in:L,P',
            'address'    => 'nullable|string',
            'phone'      => 'nullable|numeric',
        ]);

        // 2. Update Data
        $patient->update($request->all());

        // 3. Redirect
        return redirect()->route('patients.index')
                         ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        

        $patient->delete();

        return redirect()->route('patients.index')
                         ->with('success', 'Data pasien berhasil dihapus.');
    }
}