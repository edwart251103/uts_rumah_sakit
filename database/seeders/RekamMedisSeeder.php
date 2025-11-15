<?php

namespace Database\Seeders;

use App\Models\RekamMedis;
use Illuminate\Database\Seeder;

class RekamMedisSeeder extends Seeder
{
    public function run()
    {
        RekamMedis::factory()->count(15)->create();
    }
}

