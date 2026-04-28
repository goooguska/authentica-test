<?php

declare(strict_types=1);

namespace App\Services\Dto\Product;

use App\Repositories\Dto\Product\Filter;
use App\Utils\Dto\Pagination;
use App\Utils\Dto\Sort;

final class CreateInput
{
    public function __construct(
        public readonly string $name,
        public readonly float $price,
        public readonly int $categoryId,
    ) {}
}
