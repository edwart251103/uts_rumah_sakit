@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="text-center mb-4">Edit Jadwal Dokter</h4>

    <form action="{{ route('jadwal-dokter.update', $jadwalDokter->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Hari</label>
            <input type="text" name="hari" value="{{ $jadwalDokter->hari }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jam</label>
            <input type="text" name="jam" value="{{ $jadwalDokter->jam }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Nama Dokter</label>
            <input type="text" name="nama_dokter" value="{{ $jadwalDokter->nama_dokter }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Departemen / Poli</label>
            <input type="text" name="departemen" value="{{ $jadwalDokter->departemen }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Alasan (opsional)</label>
            <input type="text" name="alasan" value="{{ $jadwalDokter->alasan }}" class="form-control">
        </div>

        <div class="text-end">
            <a href="{{ route('jadwal-dokter.index') }}" class="btn btn-secondary">Kembali</a>
            <button class="btn btn-success" type="submit">Perbarui</button>
        </div>
    </form>
</div>
@endsection
