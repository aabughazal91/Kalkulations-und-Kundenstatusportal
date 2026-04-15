<?php

namespace Database\Factories;

use App\Models\PriceModule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PriceModule>
 */
class PriceModuleFactory extends Factory
{
    protected $model = PriceModule::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => $this->faker->unique()->word(),
            'label_de' => $this->faker->word(),
            'description' => $this->faker->sentence(),
            'type' => $this->faker->randomElement(['boolean', 'number', 'select', 'quantity']),
            'price' => $this->faker->numberBetween(50, 1000),
            'category' => $this->faker->randomElement(['Backend', 'Frontend', 'API']),
            'is_active' => true,
            'options' => null,
        ];
    }
}
