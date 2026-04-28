<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\Product;
use App\Services\Dto\Product\CreateInput;
use App\Services\Dto\Product\ListInput;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductService
{
    public function create(CreateInput $input): Product;

    public function paginateByInput(ListInput $input): LengthAwarePaginator;
}
