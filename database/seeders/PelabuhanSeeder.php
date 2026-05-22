<?php

namespace Database\Seeders;

use App\Models\Pelabuhan;
use Illuminate\Database\Seeder;

class PelabuhanSeeder extends Seeder
{
    public function run(): void
    {
        Pelabuhan::factory()->count(8)->create();
    }
}
