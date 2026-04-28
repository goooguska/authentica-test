<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Category;
use Illuminate\Console\Command;

class SeedCategories extends Command
{
    protected $signature = 'seed:categories';

    protected $description = 'Seed default product categories';

    public function handle(): int
    {
        $categories = ['Books', 'Clothing', 'Sports'];

        foreach ($categories as $name) {
            Category::query()->firstOrCreate(['name' => $name]);
        }

        $this->info('Categories seeded successfully');

        return self::SUCCESS;
    }
}
