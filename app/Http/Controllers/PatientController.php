<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;

class PatientController extends Controller
{
    // Menampilkan daftar semua pasien
    public function index() {
        $patients = Patient::all();
        return view('patients.index', compact('patients'));
    }

    // Menampilkan form tambah pasien
    public function create() {
        return view('patients.create');
    }

    // Menyimpan data pasien baru
    public function store(Request $request) {
        $request->validate([
            'nama' => 'required',
            'umur' => 'required|integer',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
        ]);

        Patient::create($request->only(['nama', 'umur', 'jenis_kelamin', 'alamat']));

        return redirect()->back()->with('success', 'Pasien berhasil ditambahkan!');
    }

    // Menampilkan form edit pasien
    public function edit($id) {
        $patient = Patient::findOrFail($id);
        return view('patients.edit', compact('patient'));
    }

    // Update data pasien
    public function update(Request $request, $id) {
        $request->validate([
            'nama' => 'required',
            'umur' => 'required|integer',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
        ]);

        $patient = Patient::findOrFail($id);
        $patient->update($request->only(['nama', 'umur', 'jenis_kelamin', 'alamat']));

        return redirect()->route('patients.index')->with('success', 'Data pasien berhasil diupdate!');
    }

    // Hapus data pasien
    public function destroy($id) {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        return redirect()->route('patients.index')->with('success', 'Data pasien berhasil dihapus!');
    }
}

