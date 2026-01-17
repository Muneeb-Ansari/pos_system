<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Tenant;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected $tenant;
    protected $user;
    protected $product;

    protected function setUp(): void
    {
        parent::setUp();

        // Create tenant
        $this->tenant = Tenant::factory()->create();

        // Create user
        $this->user = User::factory()->create([
            'tenant_id' => $this->tenant->id,
            'role' => 'owner'
        ]);

        // Create product
        $this->product = Product::factory()->create([
            'tenant_id' => $this->tenant->id,
            'stock_quantity' => 100,
            'price' => 50
        ]);
    }

    /** @test */
    public function owner_can_create_order()
    {
        $payload = [
            'products' => [
                ['product_id' => $this->product->id, 'quantity' => 2]
            ]
        ];

        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/orders', $payload, [
                'X-Tenant-ID' => $this->tenant->id
            ]);

        $response->assertStatus(200)
         ->assertJson([
             'success' => true,
             'data' => [
                 'tenant_id' => $this->tenant->id,
                 'user_id' => $this->user->id,
                 'status' => 'pending',
             ],
         ]);

        $this->assertDatabaseHas('orders', [
            'tenant_id' => $this->tenant->id,
            'user_id' => $this->user->id,
            'total_amount' => 100
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $this->product->id,
            'quantity' => 2
        ]);
    }

    /** @test */
    public function cannot_create_order_with_insufficient_stock()
    {
        $payload = [
            'products' => [
                ['product_id' => $this->product->id, 'quantity' => 200]
            ]
        ];

        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/orders', $payload, [
                'X-Tenant-ID' => $this->tenant->id
            ]);

        $response->assertStatus(400)
            ->assertJson([
                'success' => false
            ]);
    }
}
