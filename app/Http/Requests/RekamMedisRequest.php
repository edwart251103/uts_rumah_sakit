<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RekamMedisRequest extends FormRequest
{
    public function authorize()
    {
        return true; // sesuaikan jika ada auth
    }

    public function rules()
    {
        $id = $this->route('rekam_medis') ?? $this->route('rekam_medis'); // nama route variable kadang berbeda
        $uniqueNomor = 'unique:rekam_medis,nomor_rekam' . ($id ? (',' . $id) : '');

        return [
            'nomor_rekam' => ['required', 'max:50', $uniqueNomor],
            'nama_pasien' => 'required|string|max:150',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:30',
            'dokter_penanggungjawab' => 'nullable|string|max:150',
            'tanggal_kunjungan' => 'nullable|date',
            'diagnosa' => 'nullable|string',
            'tindakan' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ];
    }
}

