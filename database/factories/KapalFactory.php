<?php

namespace Database\Factories;

use App\Models\Kapal;
use Illuminate\Database\Eloquent\Factories\Factory;

class KapalFactory extends Factory
{
    protected $model = Kapal::class;

    public function definition()
    {
        return [
            'nama' => $this->faker->company . ' Ship',
            'tipe' => $this->faker->randomElement(['Kargo', 'Penumpang', 'Tanker', 'Kapal Tunda']),
            'kapasitas' => $this->faker->numberBetween(20, 500),
            'registrasi' => strtoupper($this->faker->bothify('??-#####')),
        ];
    }
}
