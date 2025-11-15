<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;

class DoctorController extends Controller
{
    // Menampilkan daftar semua dokter
    public function index() {
        $doctors = Doctor::all();
        return view('doctors.index', compact('doctors'));
    }

    // Menampilkan form tambah dokter
    public function create() {
        return view('doctors.create');
    }

    // Menyimpan data dokter baru
    public function store(Request $request) {
        $request->validate([
            'nama' => 'required',
            'spesialis' => 'required',
        ]);

        Doctor::create($request->only(['nama', 'spesialis']));

        return redirect()->back()->with('success', 'Dokter berhasil ditambahkan!');
    }

    // Menampilkan form edit dokter
    public function edit($id) {
        $doctor = Doctor::findOrFail($id);
        return view('doctors.edit', compact('doctor'));
    }

    // Update data dokter
    public function update(Request $request, $id) {
        $request->validate([
            'nama' => 'required',
            'spesialis' => 'required',
        ]);

        $doctor = Doctor::findOrFail($id);
        $doctor->update($request->only(['nama', 'spesialis']));

        return redirect()->route('doctors.index')->with('success', 'Data dokter berhasil diupdate!');
    }

    // Hapus data dokter
    public function destroy($id) {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();

        return redirect()->route('doctors.index')->with('success', 'Data dokter berhasil dihapus!');
    }
}
