<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RekamMedis;

class RekamMedisController extends Controller
{
    public function index()
    {
        $rekamMedis = RekamMedis::all();
        return view('rekam_medis.index', compact('rekamMedis'));
    }

    public function create()
    {
        return view('rekam_medis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_rekam' => 'required|string|max:50',
            'nama_pasien' => 'required|string|max:100',
            'dokter' => 'required|string|max:100',
            'tgl_kunjungan' => 'required|date',
        ]);

        RekamMedis::create([
            'nomor_rekam' => $request->nomor_rekam,
            'nama_pasien' => $request->nama_pasien,
            'dokter' => $request->dokter,
            'tgl_kunjungan' => $request->tgl_kunjungan,
        ]);

        return redirect()->route('rekam_medis.index')->with('success', 'Data rekam medis berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $rekamMedis = RekamMedis::findOrFail($id);
        return view('rekam_medis.edit', compact('rekamMedis'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nomor_rekam' => 'required|string|max:50',
            'nama_pasien' => 'required|string|max:100',
            'dokter' => 'required|string|max:100',
            'tgl_kunjungan' => 'required|date',
        ]);

        $rekamMedis = RekamMedis::findOrFail($id);
        $rekamMedis->update($request->all());

        return redirect()->route('rekam_medis.index')->with('success', 'Data rekam medis berhasil diperbarui.');
    }

    public function destroy($id)
    {
        RekamMedis::findOrFail($id)->delete();
        return redirect()->route('rekam_medis.index')->with('success', 'Data rekam medis berhasil dihapus.');
    }
}
