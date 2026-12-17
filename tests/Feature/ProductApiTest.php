<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_products_and_search_by_name(): void
    {
        Product::factory()->create(['name' => 'Kaos Paramadina', 'price' => 125000, 'stock' => 40]);
        Product::factory()->create(['name' => 'Tumbler Paramadina', 'price' => 95000, 'stock' => 25]);

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson('/api/products?search=kaos')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Kaos Paramadina');

        $this->getJson('/api/products?search=tidakada')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_can_show_and_return_404_for_missing_product(): void
    {
        $product = Product::factory()->create(['name' => 'Kaos Paramadina']);

        $this->getJson("/api/products/{$product->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $product->id)
            ->assertJsonPath('data.name', 'Kaos Paramadina');

        $this->getJson('/api/products/9999')
            ->assertNotFound();
    }

    public function test_can_create_product_and_validate_invalid_payload(): void
    {
        $this->postJson('/api/products', [
            'name' => 'Tumbler Paramadina',
            'price' => 95000,
            'stock' => 25,
            'description' => 'Tumbler 500 ml',
        ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Tumbler Paramadina');

        $this->assertDatabaseHas('products', [
            'name' => 'Tumbler Paramadina',
            'price' => 95000,
            'stock' => 25,
        ]);

        $this->postJson('/api/products', [
            'name' => '',
            'price' => 'abc',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'price', 'stock']);
    }

    public function test_can_update_and_delete_product(): void
    {
        $product = Product::factory()->create(['price' => 95000]);

        $this->putJson("/api/products/{$product->id}", [
            'price' => 90000,
        ])
            ->assertOk()
            ->assertJsonPath('data.price', 90000);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'price' => 90000,
        ]);

        $this->deleteJson("/api/products/{$product->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    public function test_api_explorer_page_is_accessible(): void
    {
        $this->get('/api-explorer')
            ->assertOk()
            ->assertSee('API Explorer')
            ->assertSee('/api/products');
    }
}
