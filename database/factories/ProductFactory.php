<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use App\Models\Tenant;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        return [
            'tenant_id' => Tenant::factory(),
            'name' => $this->faker->word,
            'sku' => $this->faker->unique()->bothify('SKU-###'),
            'price' => $this->faker->numberBetween(10, 100),
            'stock_quantity' => $this->faker->numberBetween(1, 100),
            'low_stock_alert' => 5,
        ];
    }
}
