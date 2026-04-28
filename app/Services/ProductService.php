<?php

declare(strict_types=1);

namespace App\Services;

use __PHP_Incomplete_Class;
use App\Contracts\Repositories\ProductRepository;
use App\Contracts\Services\ProductCacheService;
use App\Contracts\Services\ProductService as ProductServiceContract;
use App\Events\Product\ProductMutatedEvent;
use App\Models\Product;
use App\Services\Dto\Product\CreateInput;
use App\Services\Dto\Product\ListInput;
use App\Services\Dto\Product\UpdateInput;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService implements ProductServiceContract
{
    public function __construct(
        private readonly ProductRepository $repository,
        private readonly ProductCacheService $cacheService
    ) {}

    public function create(CreateInput $input): Product
    {
        $res = $this->repository->create($input);
        event(new ProductMutatedEvent());

        return $res;
    }

    public function update(UpdateInput $input): Product
    {
        $res = $this->repository->update($input);
        event(new ProductMutatedEvent());

        return $res;
    }

    public function delete(int $productId): bool
    {
        $res = $this->repository->delete($productId);
        event(new ProductMutatedEvent());

        return $res;
    }

    public function paginateByInput(ListInput $input): LengthAwarePaginator
    {
        $key = $this->cacheService->getCacheListKey();

        return $this->cacheService->remember($key, function () use ($input) {
            return $this->repository->paginateByInput($input);
        });
    }
}
