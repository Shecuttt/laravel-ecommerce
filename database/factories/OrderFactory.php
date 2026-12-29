<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'recipient_name' => fake()->name(),
            'phone' => '081234567890',
            'shipping_address' => fake()->address(),
            'total_amount' => 50000,
            'status' => OrderStatus::Pending,
            'payment_status' => PaymentStatus::Pending,
        ];
    }
}
