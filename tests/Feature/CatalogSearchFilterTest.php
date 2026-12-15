<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CatalogSearchFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_by_product_name_and_product_code(): void
    {
        $category = Category::create([
            'name' => 'Oversized Tees',
            'slug' => 'oversized-tees',
            'is_active' => true
        ]);

        $product = Product::create([
            'name' => 'Acid Wash Volt Backprint Tee',
            'slug' => 'acid-wash-volt-backprint-tee',
            'description' => '240 GSM heavyweight drop-shoulder tee.',
            'category_id' => $category->id,
            'sku' => 'DV-TEE-101',
            'price' => 1199,
            'is_active' => true,
            'is_approved' => true
        ]);

        ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'DV-TEE-101-BLK-L',
            'price' => 1199,
            'stock' => 10,
            'color' => 'Black',
            'size' => 'L',
            'fabric' => 'Cotton'
        ]);

        // 1. Search by Name
        $responseName = $this->get(route('search', ['q' => 'Acid Wash']));
        $responseName->assertStatus(200);
        $responseName->assertSee('Acid Wash Volt Backprint Tee');

        // 2. Search by base SKU
        $responseCode = $this->get(route('search', ['q' => 'DV-TEE-101']));
        $responseCode->assertStatus(200);
        $responseCode->assertSee('Acid Wash Volt Backprint Tee');

        // 3. Search by variant SKU
        $responseVarCode = $this->get(route('search', ['q' => 'DV-TEE-101-BLK-L']));
        $responseVarCode->assertStatus(200);
        $responseVarCode->assertSee('Acid Wash Volt Backprint Tee');

        // 4. Search by category name and color variant
        $this->get(route('search', ['q' => 'Oversized Tees']))
            ->assertStatus(200)
            ->assertSee('Acid Wash Volt Backprint Tee');

        $this->get(route('search', ['q' => 'Black']))
            ->assertStatus(200)
            ->assertSee('Acid Wash Volt Backprint Tee');
    }

    public function test_filter_by_price_color_fabric_size(): void
    {
        $category = Category::create([
            'name' => 'Oversized Tees',
            'slug' => 'oversized-tees',
            'is_active' => true
        ]);

        $productBlack = Product::create([
            'name' => 'Obsidian Heavyweight Cotton Tee',
            'slug' => 'obsidian-heavyweight-cotton-tee',
            'material' => 'Cotton',
            'category_id' => $category->id,
            'sku' => 'BLK-COT-01',
            'price' => 899,
            'is_active' => true,
            'is_approved' => true
        ]);
        ProductVariant::create([
            'product_id' => $productBlack->id,
            'sku' => 'BLK-COT-01-V',
            'price' => 899,
            'stock' => 10,
            'color' => 'Black',
            'size' => 'M',
            'fabric' => 'Cotton'
        ]);

        $productOlive = Product::create([
            'name' => 'Olive French Terry Boxy Tee',
            'slug' => 'olive-french-terry-boxy-tee',
            'material' => 'French Terry',
            'category_id' => $category->id,
            'sku' => 'OLV-FT-02',
            'price' => 1499,
            'is_active' => true,
            'is_approved' => true
        ]);
        ProductVariant::create([
            'product_id' => $productOlive->id,
            'sku' => 'OLV-FT-02-V',
            'price' => 1499,
            'stock' => 5,
            'color' => 'Olive',
            'size' => 'L',
            'fabric' => 'French Terry'
        ]);

        // 1. Filter by Color Black
        $responseBlack = $this->get(route('oversized-tees', ['colors' => ['Black']]));
        $responseBlack->assertStatus(200);
        $responseBlack->assertSee('Obsidian Heavyweight Cotton Tee');
        $responseBlack->assertDontSee('Olive French Terry Boxy Tee');

        // 2. Filter by Fabric French Terry
        $responseTerry = $this->get(route('oversized-tees', ['fabrics' => ['French Terry']]));
        $responseTerry->assertStatus(200);
        $responseTerry->assertSee('Olive French Terry Boxy Tee');
        $responseTerry->assertDontSee('Obsidian Heavyweight Cotton Tee');

        // 3. Filter by Size L
        $responseSizeL = $this->get(route('oversized-tees', ['sizes' => ['L']]));
        $responseSizeL->assertStatus(200);
        $responseSizeL->assertSee('Olive French Terry Boxy Tee');
        $responseSizeL->assertDontSee('Obsidian Heavyweight Cotton Tee');

        // 4. Filter by Price under_1000
        $responsePrice = $this->get(route('oversized-tees', ['price' => 'under_1000']));
        $responsePrice->assertStatus(200);
        $responsePrice->assertSee('Obsidian Heavyweight Cotton Tee');
        $responsePrice->assertDontSee('Olive French Terry Boxy Tee');
    }
}
