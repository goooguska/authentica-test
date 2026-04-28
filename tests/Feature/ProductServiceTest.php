<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ProductServiceTest extends TestCase
{
    use RefreshDatabase;

    public function testCachedPaginateResult(): void
    {
        $category = Category::query()->create([
            'name' => 'category',
        ]);

        Product::query()->create([
            'name' => 'product',
            'price' => 100,
            'category_id' => $category->id,
        ]);

        Cache::flush();

        DB::enableQueryLog();

        $response1 = $this->getJson('/api/v1/products');
        $queriesAfterFirst = count(DB::getQueryLog());

        DB::flushQueryLog();

        $response2 = $this->getJson('/api/v1/products');

        $queriesAfterSecond = count(DB::getQueryLog());

        $response1->assertOk();
        $response2->assertOk();

        $this->assertEquals(1, $response1->json('pagination.total'));
        $this->assertGreaterThan(0, $queriesAfterFirst);
        $this->assertEquals(0, $queriesAfterSecond);
    }
}