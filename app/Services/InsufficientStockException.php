<?php

namespace App\Services;

use App\Models\Product;
use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    public function __construct(public readonly Product $product, public readonly int $requested)
    {
        parent::__construct("Stok {$product->name} tidak cukup (tersisa {$product->stock}, diminta {$requested}).");
    }
}
