<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\ProductCacheService as ProductCacheServiceContract;
use Closure;
use Illuminate\Contracts\Cache\Repository;

class ProductCacheService implements ProductCacheServiceContract
{
    private const string KEY = 'products:list';

    private const int TTL = 300;

    public function __construct(private readonly Repository $cache) {}

    public function getCacheListKey(): string
    {
        return self::KEY;
    }

    public function remember(string $key, Closure $callback)
    {
        return $this->cache->remember($key, self::TTL, $callback);
    }

    public function forget(string $key): void
    {
        $this->cache->forget($key);
    }
}
