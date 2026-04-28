<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\Product;
use App\Services\Dto\Product\ListInput;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductService
{
    /**
     * @param array{
     *     name: string,
     *     price: float,
     *     category_id: int
     * } $data
     */
    public function create(array $data): Product;

    public function paginateByInput(ListInput $input): LengthAwarePaginator;
}
