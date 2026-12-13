<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\CategoryProduct;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Modul12ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_and_empty_lists_return_json(): void
    {
        $this->getJson('/api/test')->assertOk()->assertJsonPath('success', true);
        foreach (['products', 'categories'] as $resource) {
            $this->getJson('/api/'.$resource)->assertOk()
                ->assertHeader('Content-Type', 'application/json')
                ->assertJsonPath('success', true)->assertJsonPath('total_data', 0)
                ->assertJsonPath('data', []);
        }
    }

    public function test_lists_and_details_use_custom_primary_keys(): void
    {
        foreach ([7, 42] as $id) {
            $product = new Product(['name_product' => 'Produk '.$id, 'stock_product' => 3,
                'price_product' => 25000, 'desc_product' => 'Produk uji', 'id_category' => 7]);
            $product->id_product = $id;
            $product->save();
            $category = new CategoryProduct(['category_name' => 'Kategori '.$id, 'description' => 'Kategori uji']);
            $category->id_category = $id;
            $category->save();
        }
        $this->getJson('/api/products')->assertOk()->assertJsonPath('total_data', 2)
            ->assertJsonPath('data.0.id_product', 42)->assertJsonPath('data.1.id_product', 7);
        $this->getJson('/api/products/42')->assertOk()->assertJsonPath('data.id_product', 42);
        $this->getJson('/api/categories')->assertOk()->assertJsonPath('total_data', 2)
            ->assertJsonPath('data.0.id_category', 7)->assertJsonPath('data.1.id_category', 42);
        $this->getJson('/api/categories/42')->assertOk()->assertJsonPath('data.id_category', 42);
    }

    public function test_missing_ids_return_json_404(): void
    {
        foreach (['products' => 'produk', 'categories' => 'kategori'] as $resource => $label) {
            $this->getJson('/api/'.$resource.'/9999')->assertNotFound()
                ->assertHeader('Content-Type', 'application/json')
                ->assertExactJson(['success' => false,
                    'message' => 'Data '.$label.' dengan ID 9999 tidak ditemukan', 'data' => null]);
        }
    }
}
