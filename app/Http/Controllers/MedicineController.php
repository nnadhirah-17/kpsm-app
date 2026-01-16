<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Medicine::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        $medicines = $query->orderBy('stock', 'asc')->paginate(10);
        
        $medicines->appends(['search' => $request->search]);

        return view('medicines.index', compact('medicines'));
    }

    public function create()
    {
        return view('medicines.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'stock'       => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
        ], [
            'stock.min' => 'Jumlah stok tidak boleh kurang dari 0.',
            'price.min' => 'Harga tidak boleh kurang dari 0.'
        ]);

        // 2. Simpan
        Medicine::create($request->all());

        return redirect()->route('medicines.index')
                         ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $medicine = Medicine::findOrFail($id);
        return view('medicines.edit', compact('medicine'));
    }

    public function update(Request $request, $id)
    {
        $medicine = Medicine::findOrFail($id);

        // 1. Validasi
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'stock'       => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
        ]);

        // 2. Update
        $medicine->update($request->all());

        return redirect()->route('medicines.index')
                         ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $medicine = Medicine::findOrFail($id);
        $medicine->delete();

        return redirect()->route('medicines.index')
                         ->with('success', 'Data obat berhasil dihapus.');
    }
}