<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionDetailFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity = $this->faker->numberBetween(1, 5);
        $unitPrice = $this->faker->numberBetween(10000, 500000);
        $discountPerItem = $unitPrice * $this->faker->randomFloat(2, 0, 0.1);
        $lineTotal = ($unitPrice - $discountPerItem) * $quantity;

        return [
            'transaction_id' => Transaction::factory(),
            'product_id' => Product::factory(),
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'discount_per_item' => $discountPerItem,
            'line_total' => $lineTotal,
        ];
    }
}
