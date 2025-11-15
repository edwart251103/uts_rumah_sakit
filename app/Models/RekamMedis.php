<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    use HasFactory;

    protected $table = 'rekam_medis'; // nama tabel
    protected $primaryKey = 'id';

    protected $fillable = [
        'nomor_rekam',
        'nama_pasien',
        'dokter',
        'tgl_kunjungan',
    ];
}

