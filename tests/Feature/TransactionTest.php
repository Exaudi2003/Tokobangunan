<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $user;
    protected $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->user = User::factory()->create(['role' => 'user']);

        $category = Category::create(['name' => 'Alat', 'slug' => 'alat']);

        $this->product = Product::create([
            'category_id' => $category->id,
            'name' => 'Palu',
            'slug' => 'palu',
            'price' => 25000,
            'stock' => 50,
        ]);
    }

    public function test_user_can_create_transaction()
    {
        $this->actingAs($this->user);

        $response = $this->post(route('cart.store'), [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $response->assertRedirect();

        $response = $this->post(route('transactions.store'), [
            'recipient_name' => 'Budi',
            'recipient_phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka No. 1',
            'payment_method' => 'transfer',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('transactions', [
            'user_id' => $this->user->id,
            'order_status' => 'pending',
        ]);
    }

    public function test_admin_can_update_order_status()
    {
        $this->actingAs($this->user);

        $this->post(route('cart.store'), ['product_id' => $this->product->id, 'quantity' => 1]);
        $this->post(route('transactions.store'), [
            'recipient_name' => 'Budi',
            'recipient_phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka',
        ]);

        $transaction = Transaction::first();

        $this->actingAs($this->admin);
        $response = $this->put(route('admin.transactions.updateStatus', $transaction), [
            'order_status' => 'processed',
        ]);

        $response->assertRedirect();
        $this->assertEquals('processed', $transaction->fresh()->order_status);
    }

    public function test_guest_cannot_create_transaction()
    {
        $response = $this->post(route('transactions.store'), [
            'recipient_name' => 'Budi',
            'recipient_phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka',
        ]);

        $response->assertRedirect(route('login'));
    }
}
