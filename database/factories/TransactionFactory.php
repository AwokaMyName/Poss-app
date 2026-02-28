<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = $this->faker->numberBetween(50000, 1000000);
        $tax = $subtotal * 0.1;
        $discount = $subtotal * $this->faker->randomFloat(2, 0, 0.2);
        $total = $subtotal + $tax - $discount;
        $amountPaid = $total + $this->faker->numberBetween(0, 50000);
        $change = $amountPaid - $total;
        
        return [
            'user_id' => User::factory(),
            'customer_id' => Customer::factory(),
            'transaction_number' => 'TRX-' . Str::upper(Str::random(12)),
            'payment_method' => $this->faker->randomElement(['cash', 'credit_card', 'debit_card', 'transfer']),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total' => $total,
            'amount_paid' => $amountPaid,
            'change' => $change,
            'status' => $this->faker->randomElement(['draft', 'completed', 'cancelled']),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
