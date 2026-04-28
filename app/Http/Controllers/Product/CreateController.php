<?php

declare(strict_types=1);

namespace App\Http\Controllers\Product;

use App\Contracts\Services\ProductService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\CreateRequest;
use Illuminate\Http\JsonResponse;

class CreateController extends Controller
{
    public function __construct(private readonly ProductService $productService) {}

    public function __invoke(CreateRequest $request): JsonResponse
    {
        $this->productService->create($request->getData());

        return new JsonResponse(['success' => true]);
    }
}
