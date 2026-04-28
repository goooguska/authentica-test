<?php

declare(strict_types=1);

namespace App\Services\Dto\Product;

use App\Repositories\Dto\Product\Filter;
use App\Utils\Dto\Pagination;
use App\Utils\Dto\Sort;

final class ListInput
{
    public function __construct(
        public readonly Pagination $pagination,
        public readonly Sort $sort,
        public readonly Filter $filter,
    ) {}
}
