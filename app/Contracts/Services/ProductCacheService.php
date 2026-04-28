<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use Closure;

interface ProductCacheService
{
    public function getCacheListKey(): string;

    public function remember(string $key, Closure $callback);

    public function forget(string $key): void;
}
