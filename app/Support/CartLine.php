<?php

namespace App\Support;

use App\Models\Product;

final readonly class CartLine
{
    public function __construct(
        public Product $product,
        public int $quantity,
    ) {}

    public function subtotal(): int
    {
        return $this->product->price * $this->quantity;
    }

    public function exceedsStock(): bool
    {
        return $this->quantity > $this->product->stock;
    }
}
