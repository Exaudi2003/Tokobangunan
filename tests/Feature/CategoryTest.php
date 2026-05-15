<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_category()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $response = $this->post(route('admin.categories.store'), [
            'name' => 'Besi & Logam',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertStatus(302);
        $this->assertDatabaseHas('categories', [
            'name' => 'Besi & Logam',
            'slug' => 'besi-logam',
        ]);
    }

    public function test_category_slug_is_unique()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        Category::create(['name' => 'Cat', 'slug' => 'cat']);

        $this->post(route('admin.categories.store'), ['name' => 'Cat']);

        $this->assertDatabaseHas('categories', ['slug' => 'cat-1']);
    }

    public function test_category_page_returns_200()
    {
        $category = Category::create(['name' => 'Listrik', 'slug' => 'listrik']);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Kabel 2m',
            'slug' => 'kabel-2m',
            'price' => 15000,
            'stock' => 100,
        ]);

        $response = $this->get(route('categories.show', 'listrik'));
        $response->assertStatus(200);
        $response->assertSee('Kabel 2m');
    }

    public function test_duplicate_category_slug_does_not_cause_error()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        Category::create(['name' => 'Safety', 'slug' => 'safety']);
        Category::create(['name' => 'Safety', 'slug' => 'safety-1']);

        $response = $this->post(route('admin.categories.store'), ['name' => 'Safety']);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('categories', ['slug' => 'safety-2']);
    }

    public function test_guest_cannot_admin_categories()
    {
        $response = $this->get(route('admin.categories.index'));
        $response->assertRedirect(route('login'));
    }
}
