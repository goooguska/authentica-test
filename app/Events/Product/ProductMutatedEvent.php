<?php

declare(strict_types=1);

namespace App\Events\Product;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductMutatedEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
}
