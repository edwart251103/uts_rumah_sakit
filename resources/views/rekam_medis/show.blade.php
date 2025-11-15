@extends('layouts.app')

@section('content')
<h5>Detail Rekam Medis</h5>
<div class="card">
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Nomor Rekam</dt><dd class="col-sm-9">{{ $rekam->nomor_rekam }}</dd>
            <dt class="col-sm-3">Nama Pasien</dt><dd class="col-sm-9">{{ $rekam->nama_pasien }}</dd>
            <dt class="col-sm-3">Tanggal Lahir</dt><dd class="col-sm-9">{{ $rekam->tanggal_lahir?->format('d-m-Y') }}</dd>
            <dt class="col-sm-3">Jenis Kelamin</dt><dd class="col-sm-9">{{ $rekam->jenis_kelamin }}</dd>
            <dt class="col-sm-3">Telepon</dt><dd class="col-sm-9">{{ $rekam->telepon }}</dd>
            <dt class="col-sm-3">Alamat</dt><dd class="col-sm-9">{{ $rekam->alamat }}</dd>
            <dt class="col-sm-3">Dokter</dt><dd class="col-sm-9">{{ $rekam->dokter_penanggungjawab }}</dd>
            <dt class="col-sm-3">Tgl Kunjungan</dt><dd class="col-sm-9">{{ $rekam->tanggal_kunjungan?->format('d-m-Y') }}</dd>
            <dt class="col-sm-3">Diagnosa</dt><dd class="col-sm-9">{{ $rekam->diagnosa }}</dd>
            <dt class="col-sm-3">Tindakan</dt><dd class="col-sm-9">{{ $rekam->tindakan }}</dd>
            <dt class="col-sm-3">Keterangan</dt><dd class="col-sm-9">{{ $rekam->keterangan }}</dd>
        </dl>
        <a href="{{ route('rekam_medis.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
