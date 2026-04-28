<?php

declare(strict_types=1);

namespace App\Utils\Dto;

final class Pagination
{
    public function __construct(
        public readonly int $page,
        public readonly int $perPage,
    ) {}
}
