<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\Product;

interface ProductService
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
