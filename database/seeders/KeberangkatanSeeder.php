<?php

namespace Database\Seeders;

use App\Models\Keberangkatan;
use App\Models\Kapal;
use App\Models\Pelabuhan;
use Illuminate\Database\Seeder;

class KeberangkatanSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure some pelabuhans and kapals exist
        if (Pelabuhan::count() === 0) {
            Pelabuhan::factory()->count(5)->create();
        }
        if (Kapal::count() === 0) {
            Kapal::factory()->count(10)->create();
        }

        Keberangkatan::factory()->count(50)->create();
    }
}
