<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_products()
    {
        $response = $this->get(route('admin.products.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_create_product()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cat = Category::create(['name' => 'Bahan', 'slug' => 'bahan']);

        $this->actingAs($admin);

        $response = $this->post(route('admin.products.store'), [
            'category_id' => $cat->id,
            'name' => 'Semen Tiga Roda 50kg',
            'brand' => 'Tiga Roda',
            'description' => 'Semen berkualitas tinggi',
            'price' => 75000,
            'stock' => 100,
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertStatus(302);
        $this->assertDatabaseHas('products', [
            'name' => 'Semen Tiga Roda 50kg',
            'slug' => 'semen-tiga-roda-50kg',
            'price' => 75000,
        ]);
    }

    public function test_product_slug_is_unique()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cat = Category::create(['name' => 'Bahan', 'slug' => 'bahan']);

        Product::create([
            'category_id' => $cat->id,
            'name' => 'Semen Tiga Roda 50kg',
            'slug' => 'semen-tiga-roda-50kg',
            'price' => 75000,
            'stock' => 50,
        ]);

        $this->actingAs($admin);
        $response = $this->post(route('admin.products.store'), [
            'category_id' => $cat->id,
            'name' => 'Semen Tiga Roda 50kg',
            'brand' => 'Tiga Roda',
            'price' => 80000,
            'stock' => 30,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('products', [
            'slug' => 'semen-tiga-roda-50kg-1',
        ]);
    }

    public function test_admin_can_upload_product_image()
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $cat = Category::create(['name' => 'Cat', 'slug' => 'cat']);

        $this->actingAs($admin);

        $file = UploadedFile::fake()->image('produk.jpg');

        $this->post(route('admin.products.store'), [
            'category_id' => $cat->id,
            'name' => 'Cat Tembok Dulux',
            'brand' => 'Dulux',
            'price' => 150000,
            'stock' => 25,
            'image' => $file,
        ]);

        $product = Product::where('name', 'Cat Tembok Dulux')->first();
        $this->assertNotNull($product->image);
        $this->assertStringStartsWith('storage/products/', $product->image);
        $this->assertEquals(1, count(Storage::disk('public')->files('products')));
    }

    public function test_home_page_displays_products()
    {
        $cat = Category::create(['name' => 'Alat', 'slug' => 'alat']);

        Product::create([
            'category_id' => $cat->id,
            'name' => 'Test Product',
            'slug' => 'test-product',
            'price' => 50000,
            'stock' => 10,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Test Product');
    }

    public function test_category_page_shows_products()
    {
        $category = Category::create(['name' => 'Paku', 'slug' => 'paku']);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Paku 5cm',
            'slug' => 'paku-5cm',
            'price' => 5000,
            'stock' => 500,
        ]);

        $response = $this->get(route('categories.show', $category->slug));
        $response->assertStatus(200);
        $response->assertSee('Paku 5cm');
    }
}
