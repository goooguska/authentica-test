<?php

declare(strict_types=1);

namespace App\Http\Controllers\Product;

use App\Contracts\Services\ProductService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\CreateRequest;
use App\Http\Requests\Product\UpdateRequest;
use App\Http\Resources\Product\ProductResource;

class UpdateController extends Controller
{
    public function __construct(private readonly ProductService $productService) {}

    public function __invoke(UpdateRequest $request, string $productId): ProductResource
    {
       $product = $this->productService->update($request->getInput($productId));

       return new ProductResource($product);
    }
}
