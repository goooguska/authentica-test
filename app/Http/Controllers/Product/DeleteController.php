<?php

declare(strict_types=1);

namespace App\Http\Controllers\Product;

use App\Contracts\Services\ProductService;
use App\Http\Controllers\Controller;
use App\Http\Requests\BaseRequest;
use Illuminate\Http\JsonResponse;

class DeleteController extends Controller
{
    public function __construct(private readonly ProductService $productService) {}

    public function __invoke(BaseRequest $request, int $productId): JsonResponse
    {
       $this->productService->delete($productId);

       return new JsonResponse(['success' => true]);
    }
}
