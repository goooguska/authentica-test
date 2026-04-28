<?php

declare(strict_types=1);

namespace App\Utils\Traits;

use App\Utils\Dto\Pagination;

trait Pageable
{
    public function paginationRules(int $maxPerPage = 15): array
    {
        return [
            'page' => ['nullable', 'integer', 'min:1'],
            'perPage' => ['nullable', 'integer', "between:1,$maxPerPage"],
        ];
    }

    public function page(): int
    {
        return $this->input('page') ?? $this->defaultPage();
    }

    public function perPage(): int
    {
        return $this->input('perPage') ?? $this->defaultPerPage();
    }

    public function pagination(): Pagination
    {
        return new Pagination($this->page(), $this->perPage());
    }

    protected function defaultPage(): int
    {
        return 1;
    }

    protected function defaultPerPage(): int
    {
        return 15;
    }
}
