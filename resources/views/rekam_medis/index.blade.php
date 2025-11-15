@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Rekam Medis</h2>

    <a href="{{ route('rekam_medis.create') }}" class="btn btn-success mb-3">+ Tambah Data</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Rekam</th>
                <th>Nama Pasien</th>
                <th>Dokter</th>
                <th>Tanggal Kunjungan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rekamMedis as $r)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $r->nomor_rekam }}</td>
                <td>{{ $r->nama_pasien }}</td>
                <td>{{ $r->dokter }}</td>
                <td>{{ $r->tgl_kunjungan }}</td>
                <td>
                    <a href="{{ route('rekam_medis.edit', $r->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('rekam_medis.destroy', $r->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
