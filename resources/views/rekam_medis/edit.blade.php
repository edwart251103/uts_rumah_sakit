@extends('layouts.app')

@section('content')
<h3 class="mb-4">Edit Rekam Medis</h3>

<form action="{{ route('rekam_medis.update', $rekamMedis->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nomor Rekam</label>
        <input type="text" name="nomor_rekam" value="{{ $rekamMedis->nomor_rekam }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Nama Pasien</label>
        <input type="text" name="nama_pasien" value="{{ $rekamMedis->nama_pasien }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Dokter</label>
        <input type="text" name="dokter" value="{{ $rekamMedis->dokter }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Tanggal Kunjungan</label>
        <input type="date" name="tgl_kunjungan" value="{{ $rekamMedis->tgl_kunjungan }}" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('rekam_medis.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
