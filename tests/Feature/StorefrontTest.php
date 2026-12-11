<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_home_page_lists_new_arrivals_featured_and_sale_products(): void
    {
        $this->seed(ProductSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Modern Chair')      // new arrival
            ->assertSee('Dining Table')      // featured
            ->assertSee('Cozy Sofa')         // on sale
            ->assertSee('Sale');
    }

    public function test_shop_can_be_filtered_by_category(): void
    {
        $chair = Product::factory()->create(['name' => 'Oak Chair', 'slug' => 'oak-chair', 'category' => 'chairs']);
        $bed = Product::factory()->create(['name' => 'Pine Bed', 'slug' => 'pine-bed', 'category' => 'beds']);

        $this->get('/shop?category=chairs')->assertOk()->assertSee($chair->name)->assertDontSee($bed->name);
    }

    public function test_shop_search_matches_product_names(): void
    {
        Product::factory()->create(['name' => 'Velvet Sofa', 'slug' => 'velvet-sofa']);
        Product::factory()->create(['name' => 'Garden Bench', 'slug' => 'garden-bench']);

        $this->get('/shop?q=velvet')->assertOk()->assertSee('Velvet Sofa')->assertDontSee('Garden Bench');
    }

    public function test_product_page_shows_sale_price(): void
    {
        Product::factory()->create(['name' => 'Lounge Chair', 'slug' => 'lounge-chair', 'price' => 200, 'sale_price' => 150]);

        $this->get('/products/lounge-chair')->assertOk()->assertSee('Lounge Chair')->assertSee('$150.00')->assertSee('$200.00');
    }

    public function test_unknown_product_returns_404(): void
    {
        $this->get('/products/does-not-exist')->assertNotFound();
    }

    public function test_old_index_url_redirects_home(): void
    {
        $this->get('/index')->assertRedirect('/');
    }
}
