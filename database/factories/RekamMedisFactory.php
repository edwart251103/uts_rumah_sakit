<?php

namespace Database\Factories;

use App\Models\RekamMedis;
use Illuminate\Database\Eloquent\Factories\Factory;

class RekamMedisFactory extends Factory
{
    protected $model = RekamMedis::class;

    public function definition()
    {
        return [
            'nomor_rekam' => strtoupper($this->faker->bothify('RM-####')),
            'nama_pasien' => $this->faker->name,
            'tanggal_lahir' => $this->faker->date('Y-m-d', '2005-01-01'),
            'jenis_kelamin' => $this->faker->randomElement(['L','P']),
            'alamat' => $this->faker->address,
            'telepon' => $this->faker->phoneNumber,
            'dokter_penanggungjawab' => 'Dr. ' . $this->faker->lastName,
            'tanggal_kunjungan' => $this->faker->dateTimeBetween('-1 years', 'now')->format('Y-m-d'),
            'diagnosa' => $this->faker->sentence(4),
            'tindakan' => $this->faker->sentence(6),
            'keterangan' => $this->faker->sentence(8),
        ];
    }
}
