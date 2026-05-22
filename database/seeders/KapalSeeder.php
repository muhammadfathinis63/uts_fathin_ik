<?php

namespace Database\Seeders;

use App\Models\Kapal;
use Illuminate\Database\Seeder;

class KapalSeeder extends Seeder
{
    public function run(): void
    {
        Kapal::factory()->count(20)->create();
    }
}
