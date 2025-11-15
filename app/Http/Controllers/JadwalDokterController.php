<?php

namespace App\Http\Controllers;

use App\Models\JadwalDokter;
use Illuminate\Http\Request;

class JadwalDokterController extends Controller
{
    public function index()
    {
        $jadwals = JadwalDokter::all();
        return view('jadwal_dokter.index', compact('jadwals'));
    }

    public function create()
    {
        return view('jadwal_dokter.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'hari' => 'required',
            'jam' => 'required',
            'nama_dokter' => 'required',
            'departemen' => 'required',
        ]);

        JadwalDokter::create($request->all());
        return redirect()->route('jadwal-dokter.index')->with('success', 'Jadwal dokter berhasil ditambahkan!');
    }

    public function edit(JadwalDokter $jadwalDokter)
    {
        return view('jadwal_dokter.edit', compact('jadwalDokter'));
    }

    public function update(Request $request, JadwalDokter $jadwalDokter)
    {
        $request->validate([
            'hari' => 'required',
            'jam' => 'required',
            'nama_dokter' => 'required',
            'departemen' => 'required',
        ]);

        $jadwalDokter->update($request->all());
        return redirect()->route('jadwal-dokter.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(JadwalDokter $jadwalDokter)
    {
        $jadwalDokter->delete();
        return redirect()->route('jadwal-dokter.index')->with('success', 'Data berhasil dihapus!');
    }
}
