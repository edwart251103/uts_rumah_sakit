@php
    $old = old() ?: ($rekam?->toArray() ?? []);
@endphp

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Nomor Rekam</label>
        <input name="nomor_rekam" class="form-control @error('nomor_rekam') is-invalid @enderror"
               value="{{ $old['nomor_rekam'] ?? '' }}">
        @error('nomor_rekam') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-8">
        <label class="form-label">Nama Pasien</label>
        <input name="nama_pasien" class="form-control @error('nama_pasien') is-invalid @enderror"
               value="{{ $old['nama_pasien'] ?? '' }}">
        @error('nama_pasien') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" value="{{ $old['tanggal_lahir'] ?? '' }}">
    </div>

    <div class="col-md-3">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select">
            <option value="">-- Pilih --</option>
            <option value="L" {{ ( ($old['jenis_kelamin'] ?? '') == 'L') ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ ( ($old['jenis_kelamin'] ?? '') == 'P') ? 'selected' : '' }}>Perempuan</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Telepon</label>
        <input name="telepon" class="form-control" value="{{ $old['telepon'] ?? '' }}">
    </div>

    <div class="col-12">
        <label class="form-label">Alamat</label>
        <input name="alamat" class="form-control" value="{{ $old['alamat'] ?? '' }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Dokter Penanggungjawab</label>
        <input name="dokter_penanggungjawab" class="form-control" value="{{ $old['dokter_penanggungjawab'] ?? '' }}">
    </div>

    <div class="col-md-3">
        <label class="form-label">Tanggal Kunjungan</label>
        <input type="date" name="tanggal_kunjungan" class="form-control" value="{{ $old['tanggal_kunjungan'] ?? '' }}">
    </div>

    <div class="col-md-12">
        <label class="form-label">Diagnosa</label>
        <input name="diagnosa" class="form-control" value="{{ $old['diagnosa'] ?? '' }}">
    </div>

    <div class="col-md-12">
        <label class="form-label">Tindakan</label>
        <textarea name="tindakan" class="form-control" rows="3">{{ $old['tindakan'] ?? '' }}</textarea>
    </div>

    <div class="col-md-12">
        <label class="form-label">Keterangan</label>
        <textarea name="keterangan" class="form-control" rows="2">{{ $old['keterangan'] ?? '' }}</textarea>
    </div>
</div>
