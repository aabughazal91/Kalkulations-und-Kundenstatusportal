<?php

namespace Database\Factories;

use App\Models\InquiryItem;
use App\Models\Inquiry;
use App\Models\PriceModule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InquiryItem>
 */
class InquiryItemFactory extends Factory
{
    protected $model = InquiryItem::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'inquiry_id' => Inquiry::factory(),
            'price_module_id' => PriceModule::factory(),
            'customer_choice' => $this->faker->word(),
            'price_at_time' => $this->faker->numberBetween(50, 1000),
            'quantity' => $this->faker->numberBetween(1, 5),
        ];
    }
}
