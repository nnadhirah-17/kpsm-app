<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Doctor::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('specialist', 'like', "%{$search}%");
        }

        $doctors = $query->orderBy('name', 'asc')->paginate(10);
        
        $doctors->appends(['search' => $request->search]);

        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'name'       => 'required|string|max:255',
            'specialist' => 'required|string|max:255',
            'phone'      => 'nullable|numeric',
            'email'      => 'nullable|email',
            'address'    => 'nullable|string',
        ], [
            'name.required'       => 'Nama dokter wajib diisi.',
            'specialist.required' => 'Spesialis wajib diisi.',
        ]);

        // 2. Simpan
        Doctor::create($request->all());

        return redirect()->route('doctors.index')
                         ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('doctors.edit', compact('doctor'));
    }

    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        // 1. Validasi
        $request->validate([
            'name'       => 'required|string|max:255',
            'specialist' => 'required|string|max:255',
            'phone'      => 'nullable|numeric',
            'email'      => 'nullable|email',
            'address'    => 'nullable|string',
        ]);

        // 2. Update
        $doctor->update($request->all());

        return redirect()->route('doctors.index')
                         ->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        if ($doctor->registrations()->exists()) {
            return back()->with('error', 'Gagal menghapus! Dokter ini memiliki riwayat pemeriksaan pasien. Data tidak boleh hilang.');
        }

        $doctor->delete();

        return redirect()->route('doctors.index')
                         ->with('success', 'Data dokter berhasil dihapus.');
    }
}