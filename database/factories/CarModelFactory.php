<?php

namespace Database\Factories;

use App\Models\CarBrand;
use App\Models\CarModel;
use Illuminate\Database\Eloquent\Factories\Factory;

class CarModelFactory extends Factory
{
    protected $model = CarModel::class;

    public function definition(): array
    {
        return [
            'api_code' => $this->faker->unique()->numberBetween(1, 1000),
            'name' => $this->faker->unique()->word(),
            'brand_id' => CarBrand::factory(),
            'observation' => $this->faker->sentence(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
