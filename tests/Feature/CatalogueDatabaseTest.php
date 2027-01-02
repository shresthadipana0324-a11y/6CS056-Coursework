<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogueDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_users_have_member_role_by_default(): void
    {
        $user = User::factory()->create();

        $this->assertSame('member', $user->refresh()->role);
    }

    public function test_category_and_product_relationship(): void
    {
        $category = Category::create([
            'name' => 'Cleanser',
        ]);

        $product = $category->products()->create([
            'name' => 'Foaming Cleanser',
            'brand' => 'CeraVe',
        ]);

        $this->assertEquals($category->id, $product->category->id);
        $this->assertCount(1, $category->products);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $category = Category::create([
            'name' => 'Moisturizer',
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Soft Moisturizer',
            'brand' => 'Nivea',
        ]);

        $this->expectException(QueryException::class);

        $category->delete();
    }
}