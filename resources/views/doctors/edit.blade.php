@extends('layouts.app')

@section('content')
<h2>Edit Dokter</h2>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('doctors.update', $doctor->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nama Dokter</label>
        <input type="text" name="nama" class="form-control" value="{{ $doctor->nama }}" required>
    </div>
    <div class="mb-3">
        <label>Spesialis</label>
        <input type="text" name="spesialis" class="form-control" value="{{ $doctor->spesialis }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection
