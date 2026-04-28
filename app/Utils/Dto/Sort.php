<?php

declare(strict_types=1);

namespace App\Utils\Dto;

use ArrayIterator;
use IteratorAggregate;

final class Sort implements IteratorAggregate
{
    /**
     * @var string[]
     */
    public array $data;

    /**
     * @param array<string, string> $sort
     */
    public function __construct(array $sort = [])
    {
        $this->data = $sort;
    }

    public function add(string $param, string $direction): self
    {
        $this->data[$param] = strtolower($direction);

        return $this;
    }

    public function getIterator(): ArrayIterator
    {
        return new ArrayIterator($this->data);
    }
}
