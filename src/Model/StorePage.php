<?php
declare(strict_types=1);

namespace App\Model;

final class StorePage
{
    public function __construct(
        public readonly string $storeName,
        public readonly string $tagline,
        public readonly array $benefits
    ) {}
}
