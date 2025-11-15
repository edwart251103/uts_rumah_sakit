@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="text-center mb-4 fw-bold">Data Jadwal Dokter</h4>

    <div class="mb-3 text-end">
        <a href="{{ route('jadwal-dokter.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg"></i> Tambah Jadwal
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-success">
            <tr>
                <th>No</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Nama Dokter</th>
                <th>Departemen / Poli</th>
                <th>Alasan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jadwals as $i => $j)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $j->hari }}</td>
                <td>{{ $j->jam }}</td>
                <td>{{ $j->nama_dokter }}</td>
                <td>{{ $j->departemen }}</td>
                <td>{{ $j->alasan ?? '-' }}</td>
                <td>
                    <a href="{{ route('jadwal-dokter.edit', $j->id) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <form action="{{ route('jadwal-dokter.destroy', $j->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">-- Belum ada data --</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
