<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Repositories\ProductRepository;
use App\Contracts\Services\ProductService as ProductServiceContract;
use App\Models\Product;

class ProductService implements ProductServiceContract
{
    public function __construct(
        private readonly ProductRepository $repository,
    ) {}

    public function create(array $data): Product
    {
        return $this->repository->create($data);
    }
}
