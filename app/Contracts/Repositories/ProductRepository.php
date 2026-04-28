<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Product;

interface ProductRepository
{
    /**
     * @param array{
     *     name: string,
     *     price: float,
     *     categoryId: int
     * } $data
     */
    public function create(array $data): Product;
}
