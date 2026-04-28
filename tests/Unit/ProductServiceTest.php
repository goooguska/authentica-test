<?php

declare(strict_types=1);

use App\Contracts\Repositories\ProductRepository;
use App\Contracts\Services\ProductCacheService;
use App\Models\Product;
use App\Repositories\Dto\Product\Filter;
use App\Services\Dto\Product\ListInput;
use App\Services\ProductService;
use App\Utils\Dto\Pagination;
use App\Utils\Dto\Sort;
use Illuminate\Pagination\LengthAwarePaginator;
use PHPUnit\Framework\TestCase;

class ProductServiceTest extends TestCase
{
    public function testCachedPaginateResult()
    {
        $product = new Product([
            'id' => 1,
            'name' => 'test',
            'price' => 100.00,
            'category_id' => 1,
        ]);

        $paginator = new LengthAwarePaginator(collect([$product]), 1, 15, 1);

        $repository = $this->createMock(ProductRepository::class);
        $repository->expects($this->once())->method('paginateByInput')->willReturn($paginator);

        $cache = $this->createMock(ProductCacheService::class);

        $cacheKey = 'products:list';
        $cache->method('getCacheListKey')->willReturn($cacheKey);

        $cache->expects($this->once())->method('remember')->with($cacheKey)
            ->willReturnCallback(function ($key, $callback) {
                return $callback();
            });

        $service = new ProductService($repository, $cache);

        $input = new ListInput(new Pagination(1, 15), new Sort(), new Filter());
        $result = $service->paginateByInput($input);
        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
        $this->assertEquals(1, $result->total());
    }
}
