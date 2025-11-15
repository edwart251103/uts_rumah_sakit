@extends('layouts.app')

@section('content')
<h2>Dashboard Rumah Sakit Mini</h2>
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Dokter</h5>
                <p class="card-text fs-3">{{ $totalDoctors }}</p>
                <a href="{{ route('doctors.index') }}" class="btn btn-light btn-sm">Lihat Dokter</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Pasien</h5>
                <p class="card-text fs-3">{{ $totalPatients }}</p>
                <a href="{{ route('patients.index') }}" class="btn btn-light btn-sm">Lihat Pasien</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Rekam Medis</h5>
                <p class="card-text fs-3">{{ $totalRekamMedis }}</p>
                <a href="{{ route('rekam_medis.index') }}" class="btn btn-light btn-sm">Lihat Rekam Medis</a>
            </div>
        </div>
    </div>
</div>
@endsection
