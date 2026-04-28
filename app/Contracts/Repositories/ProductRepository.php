<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Product;
use App\Services\Dto\Product\ListInput;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductRepository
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
