<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\Inventory;
use App\Models\User;

class InventoryTest extends TestCase
{
    public function test_can_list_inventory()
    {
        $token = $this->createAuthToken();
        Inventory::factory()->count(5)->create();

        $response = $this->getJson('/api/inventory', $this->authHeaders($token));

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'category', 'quantity', 'unit', 'price', 'min_stock'],
                ],
                'meta' => ['current_page', 'last_page', 'total'],
            ]);
    }

    public function test_can_show_inventory_item()
    {
        $token = $this->createAuthToken();
        $item = Inventory::factory()->create();

        $response = $this->getJson("/api/inventory/{$item->id}", $this->authHeaders($token));

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id'   => $item->id,
                    'name' => $item->name,
                ],
            ]);
    }

    public function test_can_list_categories()
    {
        $token = $this->createAuthToken();

        $response = $this->getJson('/api/inventory/categories', $this->authHeaders($token));

        $response->assertStatus(200)
            ->assertJsonStructure([
                'categories',
            ]);
    }

    public function test_can_filter_inventory_by_category()
    {
        $token = $this->createAuthToken();
        Inventory::factory()->create(['category' => 'carnes']);
        Inventory::factory()->create(['category' => 'bebidas']);

        $response = $this->getJson('/api/inventory?category=carnes', $this->authHeaders($token));

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
    }

    public function test_can_search_inventory()
    {
        $token = $this->createAuthToken();
        Inventory::factory()->create(['name' => 'Res']);
        Inventory::factory()->create(['name' => 'Pollo']);
        Inventory::factory()->create(['name' => 'Arroz']);

        $response = $this->getJson('/api/inventory?search=Res', $this->authHeaders($token));

        $response->assertStatus(200);
        $data = $response->json('data');
        $names = array_column($data, 'name');
        $this->assertContains('Res', $names);
    }
}
