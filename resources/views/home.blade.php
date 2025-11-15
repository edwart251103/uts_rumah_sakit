@extends('layouts.app')

@section('content')

<div class="container text-center">

```
<!-- Kartu Informasi Rumah Sakit -->
<div class="card mb-4 border-primary shadow-sm">
    <div class="card-header bg-primary text-white text-start">
        Informasi Rumah Sakit
    </div>
    <div class="card-body text-start">
        <div class="row align-items-center">
            <!-- Kolom Kiri: Informasi -->
            <div class="col-md-8">
                <p><strong>Nama Rumah Sakit:</strong> Rumah Sakit Universitas Hang Tuah Pekanbaru</p>
                <p><strong>Alamat:</strong> Jl. Mustafa Sari No. 05, Tangkerang Selatan Pekanbaru</p>
                <p><strong>Nomor Telepon:</strong> (0761) 123456</p>
                <p><strong>Email:</strong> info@rsuhtp.com</p>
            </div>
            <!-- Kolom Kanan: Gambar -->
            <div class="col-md-4 text-center">
                <img src= "{{ asset('img/rumahsakit.jpg') }}"
                     class="img-fluid rounded shadow-sm border border-2 border-primary" 
                     alt="Rumah Sakit" width="350" height="250"
                     onerror="this.onerror=null; this.src='https://via.placeholder.com/350x250?text=Gambar+Tidak+Ditemukan';">
            </div>
        </div>
    </div>
</div>

<!-- Kartu Menu Utama -->
<div class="row text-center g-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-person-plus"></i> Pendaftaran Pasien</h5>
                <p>Formulir pendaftaran pasien baru dan lama.</p>
                <a href="#" class="btn btn-primary">Lihat Formulir</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-calendar2-week"></i> Jadwal Dokter</h5>
                <p>Informasi lengkap mengenai jadwal praktik dokter.</p>
                <a href="{{ route('jadwal-dokter.index') }}" class="btn btn-success">Lihat Jadwal</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-hospital"></i> Informasi Tempat Tidur</h5>
                <p>Ketersediaan dan status kamar pasien.</p>
                <a href="#" class="btn btn-success">Lihat Ketersediaan</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-file-earmark-medical"></i> Rekam Medis</h5>
                <p>Akses data rekam medis pasien (butuh login).</p>
                <a href="{{ route('rekam_medis.index') }}" class="btn btn-danger">Akses Rekam Medis</a>
            </div>
        </div>
    </div>
</div>

<!-- Kontak & Lokasi -->
<div class="row mt-5">
    <div class="col-md-6 text-start">
        <h5><i class="bi bi-telephone"></i> Hubungi Kami</h5>
        <p>Jika Anda memerlukan bantuan, hubungi kami di:</p>
        <p><strong>Telepon:</strong> (0761) 123456</p>
        <p><strong>Email:</strong> info@rsuhtp.com</p>
        <p><strong>Jam Operasional:</strong> 24 Jam</p>
    </div>
    <div class="col-md-6">
        <h5><i class="bi bi-geo-alt"></i> Lokasi Kami</h5>
        <iframe src="https://www.google.com/maps?q=Universitas+Hang+Tuah+Pekanbaru&output=embed" 
                width="100%" height="250" style="border:0;" allowfullscreen></iframe>
    </div>
</div>
```

</div>
@endsection
