<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property string $name
 * @property float $price
 * @property int $category_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property-read Category|null $category
 */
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
