<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Doctor::create([
            'nama' => 'Dr. Budi Santoso',
            'spesialis' => 'Umum',
            'hari_praktek' => 'Senin - Jumat',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '15:00:00',
        ]);

        Doctor::create([
            'nama' => 'Dr. Siti Aminah',
            'spesialis' => 'Pediatri',
            'hari_praktek' => 'Selasa & Kamis',
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '13:00:00',
        ]);
    }
}
