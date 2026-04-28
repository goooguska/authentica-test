<?php

declare(strict_types=1);

namespace App\Http\Controllers\Product;

use App\Contracts\Services\ProductService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ListRequest;
use App\Http\Resources\Product\ProductPaginatedResource;

class ListController extends Controller
{
    public function __construct(private readonly ProductService $productService) {}

    public function __invoke(ListRequest $request): ProductPaginatedResource
    {
        $paginator = $this->productService->paginateByInput($request->getInput());

        return new ProductPaginatedResource($paginator);
    }
}
