<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\Repositories\ProductRepository as ProductRepositoryContract;
use App\Models\Product;
use App\Repositories\Dto\Product\Filter;
use App\Services\Dto\Product\CreateInput;
use App\Services\Dto\Product\ListInput;
use App\Services\Dto\Product\UpdateInput;
use App\Utils\Dto\Sort;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductRepository implements ProductRepositoryContract
{
    public function create(CreateInput $input): Product
    {
        return Product::query()->create([
            'name' => $input->name,
            'price' => $input->price,
            'category_id' => $input->categoryId
        ]);
    }

    public function update(UpdateInput $input): Product
    {
        $product = Product::query()->findOrFail($input->id);

        $product->update([
            'name' => $input->name,
            'price' => $input->price,
            'category_id' => $input->categoryId,
        ]);

        return $product->fresh();
    }

    public function delete(int $productId): bool
    {
        return (bool) Product::query()->where('id', $productId)->delete();
    }

    public function paginateByInput(ListInput $input): LengthAwarePaginator
    {
        $baseQuery = Product::query()->with(['category']);

        $this->applyFilters($baseQuery, $input->filter);
        $this->applySort($baseQuery, $input->sort);

        return $baseQuery->paginate(perPage: $input->pagination->perPage, page: $input->pagination->page);
    }

    private function applyFilters(Builder $query, Filter $filter): void
    {
        if ($filter->categoryId !== null) {
            $query->where('category_id', $filter->categoryId);
        }

        if ($filter->priceMin !== null) {
            $query->where('price', '>=', $filter->priceMin);
        }

        if ($filter->priceMax !== null) {
            $query->where('price', '<=', $filter->priceMax);
        }

        if ($filter->query !== null) {
            $query->where('name', 'like', "%$filter->query%");
        }
    }

    private function applySort(Builder $builder, Sort $sort): Builder
    {
        $allowed = [
            'created_at' => 'created_at',
            'price' => 'price',
        ];

        foreach ($sort as $param => $direction) {
            if (isset($allowed[$param])) {
                $builder->orderBy($allowed[$param], $direction);
            }
        }

        return $builder;
    }
}
