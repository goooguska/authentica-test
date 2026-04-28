<?php

declare(strict_types=1);

namespace App\Http\Requests\Product;

use App\Http\Requests\BaseRequest;
use App\Repositories\Dto\Product\Filter;
use App\Services\Dto\Product\ListInput;
use App\Utils\Dto\Sort;
use App\Utils\Traits\Pageable;

class ListRequest extends BaseRequest
{
    use Pageable;

    private string $params = 'price, createdAt';

    private string $directions = 'asc,desc,ASC,DESC';

    public function rules(): array
    {
        return [
            ...$this->paginationRules(),
            ...$this->filterRules(),
            ...$this->sortRules(),
        ];
    }

    public function getInput(): ListInput
    {
        return new ListInput(
            $this->pagination(),
            $this->getSort(),
            $this->getFilter(),
        );
    }

    private function getSort(): Sort
    {
        $sort = new Sort();
        foreach ($this->input('sort') ?? [] as $param => $direction) {
            $sort->add($param, $direction);
        }

        if ($sort->data === []) {
            $sort->add('created_at', 'desc');
        }

        return $sort;
    }

    private function getFilter(): Filter
    {
        return new Filter(
            categoryId: $this->input('filter.category_id'),
            priceMin: $this->input('filter.price_min'),
            priceMax: $this->input('filter.price_max'),
            query: $this->input('filter.query'),
        );
    }

    private function filterRules(): array
    {
        return [
            'filter' => ['nullable', 'array'],
            'filter.category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'filter.price_min' => ['nullable', 'numeric', 'min:0'],
            'filter.price_max' => ['nullable', 'numeric', 'min:0'],
            'filter.query' => ['nullable', 'string'],
        ];
    }

    private function sortRules(): array
    {
       return [
           'sort' => ['nullable', 'array'],
           'sort.param' => ['nullable', 'string', "in:$this->params"],
           'sort.direction' => ['nullable', 'string', "in:$this->directions"],
       ];
    }

    /**
     * @return  array{
     *     name: string,
     *     price: float,
     *     categoryId: int
     * }
     */
    public function getData(): array
    {
        return [
            'name' => $this->input('name'),
            'price' => $this->input('price'),
            'categoryId' => $this->input('categoryId'),
        ];
    }
}
