<?php

declare(strict_types=1);

namespace App\Repositories\Dto\Product;

final class Filter
{
    public function __construct(
        public readonly ?int $categoryId = null,
        public readonly ?float $priceMin = null,
        public readonly ?float $priceMax = null,
        public readonly ?string $query = null,
    ) {}
}
