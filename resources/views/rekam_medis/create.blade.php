@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Data Rekam Medis</h2>
    <form action="{{ route('rekam_medis.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nomor_rekam" class="form-label">Nomor Rekam</label>
            <input type="text" name="nomor_rekam" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="nama_pasien" class="form-label">Nama Pasien</label>
            <input type="text" name="nama_pasien" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="dokter" class="form-label">Dokter</label>
            <input type="text" name="dokter" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tgl_kunjungan" class="form-label">Tanggal Kunjungan</label>
            <input type="date" name="tgl_kunjungan" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('rekam_medis.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
