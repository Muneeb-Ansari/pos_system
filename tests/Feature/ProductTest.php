<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Tenant;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected $tenant;
    protected $user;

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
    }

    /** @test */
    public function owner_can_create_product()
    {
        $payload = [
            'name' => 'Coca Cola',
            'sku' => 'COCA123',
            'price' => 50,
            'stock_quantity' => 100,
            'low_stock_alert' => 10
        ];

        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/products', $payload, [
                'X-Tenant-ID' => $this->tenant->id
            ]);

        $response->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'data' => ['name' => 'Coca Cola', 'sku' => 'COCA123'],
                'message' => 'Product created successfully'
            ]);

        $this->assertDatabaseHas('products', [
            'tenant_id' => $this->tenant->id,
            'name' => 'Coca Cola',
            'sku' => 'COCA123'
        ]);
    }

    /** @test */
    public function owner_can_update_product()
    {
        $product = Product::factory()->create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Pepsi',
            'sku' => 'PEP123',
            'price' => 40,
            'stock_quantity' => 50,
            'low_stock_alert' => 5
        ]);

        $payload = [
            'name' => 'Pepsi Max',
            'price' => 45,
            // 'sku' => $product->sku,
            'stock_quantity' => 60,
            // 'low_stock_alert' => $product->low_stock_alert
        ];

        $response = $this->actingAs($this->user, 'sanctum')
            ->putJson("/api/products/{$product->id}", $payload, [
                'X-Tenant-ID' => $this->tenant->id
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => ['name' => 'Pepsi Max', 'price' => 45],
                'message' => 'Product updated successfully'
            ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Pepsi Max',
            'price' => 45
        ]);
    }

    /** @test */
    public function owner_can_delete_product()
    {
        $product = Product::factory()->create([
            'tenant_id' => $this->tenant->id,
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->deleteJson("/api/products/{$product->id}", [], [
                'X-Tenant-ID' => $this->tenant->id
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => null,
                'message' => 'Product deleted successfully'
            ]);

        $this->assertDatabaseMissing('products', [
            'id' => $product->id
        ]);
    }

    /** @test */
    public function cannot_access_product_of_another_tenant()
    {
        $otherTenant = Tenant::factory()->create();
        $product = Product::factory()->create([
            'tenant_id' => $otherTenant->id,
            'name' => 'Sprite'
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson("/api/products/{$product->id}", [
                'X-Tenant-ID' => $this->tenant->id
            ]);

        $response->assertStatus(404);
    }
}
