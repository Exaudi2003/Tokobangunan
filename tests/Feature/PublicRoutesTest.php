<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicRoutesTest extends TestCase
{
    public function test_home_page_returns_success()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_category_page_requires_no_auth()
    {
        $response = $this->get('/kategori/non-existent-slug');

        $response->assertStatus(404);
    }

    public function test_product_detail_page_requires_no_auth()
    {
        $response = $this->get('/products/99999');

        $response->assertStatus(404);
    }
}
