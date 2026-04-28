<?php

declare(strict_types=1);

namespace App\Http\Requests\Product;

use App\Http\Requests\BaseRequest;

class CreateRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'categoryId' => ['nullable', 'exists:categories,id'],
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
