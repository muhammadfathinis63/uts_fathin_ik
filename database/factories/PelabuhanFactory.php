<?php

namespace Database\Factories;

use App\Models\Pelabuhan;
use Illuminate\Database\Eloquent\Factories\Factory;

class PelabuhanFactory extends Factory
{
    protected $model = Pelabuhan::class;

    public function definition()
    {
        return [
            'nama' => $this->faker->company . ' Port',
            'kota' => $this->faker->city,
            'kapasitas' => $this->faker->numberBetween(50, 1000),
            'alamat' => $this->faker->address,
        ];
    }
}
