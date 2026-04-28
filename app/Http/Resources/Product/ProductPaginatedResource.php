<?php

declare(strict_types=1);

namespace App\Http\Resources\Product;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductPaginatedResource extends JsonResource
{
    public function __construct(LengthAwarePaginator $resource)
    {
        parent::__construct($resource);
    }

    protected function paginationInformation(): array
    {
        return [
            'currentPage' => $this->resource->currentPage(),
            'lastPage' => $this->resource->lastPage(),
            'perPage' => $this->resource->perPage(),
            'from' => $this->resource->firstItem(),
            'to' => $this->resource->lastItem(),
            'total' => $this->resource->total(),
        ];
    }

    public function toResponse($request): JsonResponse
    {
        $items = $this->resource->getCollection()->map(fn ($item) => new ProductResource($item)->toArray($request));

        return new JsonResponse([
            'items' => $items,
            'pagination' => $this->paginationInformation(),
        ]);
    }
}