<?php

namespace Database\Factories;

use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inquiry>
 */
class InquiryFactory extends Factory
{
    protected $model = Inquiry::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'quote_number' => 'QUOTE-' . $this->faker->unique()->numerify('######'),
            'user_id' => User::factory(),
            'session_id' => $this->faker->uuid(),
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
            'total_estimated_price' => $this->faker->numberBetween(100, 5000),
            'pdf_path' => null,
        ];
    }
}
