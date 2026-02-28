<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->unique()->word();
        $price = $this->faker->numberBetween(10000, 500000);
        $cost = $price * $this->faker->randomFloat(2, 0.5, 0.8);
        
        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'sku' => $this->faker->unique()->bothify('SKU-####-??'),
            'slug' => Str::slug($name),
            'price' => $price,
            'cost' => $cost,
            'stock' => $this->faker->numberBetween(0, 100),
            'reorder_level' => 10,
            'image' => null,
            'is_active' => true,
            'description' => $this->faker->paragraph(),
        ];
    }
}
