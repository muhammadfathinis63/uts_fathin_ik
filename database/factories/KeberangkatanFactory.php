<?php

namespace Database\Factories;

use App\Models\Keberangkatan;
use App\Models\Kapal;
use App\Models\Pelabuhan;
use Illuminate\Database\Eloquent\Factories\Factory;

class KeberangkatanFactory extends Factory
{
    protected $model = Keberangkatan::class;

    public function definition()
    {
        return [
            'kapal_id' => Kapal::factory(),
            'pelabuhan_id' => Pelabuhan::factory(),
            'tujuan' => $this->faker->city,
            'waktu_berangkat' => $this->faker->dateTimeBetween('-1 month', '+1 month'),
            'waktu_tiba' => $this->faker->dateTimeBetween('+1 day', '+2 months'),
        ];
    }
}
