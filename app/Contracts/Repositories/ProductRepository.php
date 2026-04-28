<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Product;
use App\Services\Dto\Product\CreateInput;
use App\Services\Dto\Product\ListInput;
use App\Services\Dto\Product\UpdateInput;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductRepository
{
    public function create(CreateInput $input): Product;

    public function update(UpdateInput $input): Product;

    public function delete(int $productId): bool;

    public function paginateByInput(ListInput $input): LengthAwarePaginator;
}
