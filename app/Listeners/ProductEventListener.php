<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Contracts\Services\ProductCacheService;
use App\Events\Product\ProductMutatedEvent;

class ProductEventListener
{
    public function __construct(
        private readonly ProductCacheService $cacheService
    ) {}

    public function handle(ProductMutatedEvent $event): void
    {
        $key = $this->cacheService->getCacheListKey();
        $this->cacheService->forget($key);
    }
}
