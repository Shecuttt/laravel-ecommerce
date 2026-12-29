<?php

namespace Database\Factories;

use App\Models\DeliveryArea;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DeliveryArea>
 */
class DeliveryAreaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Kecamatan '.fake()->unique()->lastName(),
            'shipping_fee' => 10000,
            'is_active' => true,
        ];
    }
}
