<?php

declare(strict_types=1);

namespace App\Services;

use __PHP_Incomplete_Class;
use App\Contracts\Repositories\ProductRepository;
use App\Contracts\Services\ProductCacheService;
use App\Contracts\Services\ProductService as ProductServiceContract;
use App\Models\Product;
use App\Services\Dto\Product\ListInput;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService implements ProductServiceContract
{
    public function __construct(
        private readonly ProductRepository $repository,
        private readonly ProductCacheService $cacheService
    ) {}

    public function create(array $data): Product
    {
        return $this->repository->create($data);
    }

    public function paginateByInput(ListInput $input): LengthAwarePaginator
    {
        $key = $this->cacheService->getCacheListKey();

        return $this->cacheService->remember($key, function () use ($input) {
            return $this->repository->paginateByInput($input);
        });
    }
}
