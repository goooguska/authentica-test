<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\Repositories\ProductRepository as ProductRepositoryContract;
use App\Models\Product;

class ProductRepository implements ProductRepositoryContract
{
    public function create(array $data): Product
    {
        return Product::query()->create([
            'name' => $data['name'],
            'price' => $data['price'],
            'category_id' => $data['categoryId'],
        ]);
    }
}
