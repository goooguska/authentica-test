<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable
        = [
            'name',
            'price',
            'category_id',
            'created_at',
            'updated_at',
        ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
