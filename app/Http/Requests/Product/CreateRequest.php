<?php

declare(strict_types=1);

namespace App\Http\Requests\Product;

use App\Http\Requests\BaseRequest;
use App\Services\Dto\Product\CreateInput;

class CreateRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
        ];
    }

    public function getInput(): CreateInput
    {
        return new CreateInput(
            name: $this->input('name'),
            price: $this->input('price'),
            categoryId: $this->input('category_id'),
        );
    }
}
