<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    protected $model = Item::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'unit' => $this->faker->randomElement(['pcs', 'kg']),
            'weight' => $this->faker->randomFloat(2, 0.5, 10),
            'price' => $this->faker->numberBetween(1000, 10000),
            'stok' => $this->faker->numberBetween(20, 100),
            'sku' => 'SKU-' . strtoupper($this->faker->unique()->lexify('???')),
        ];
    }
}
