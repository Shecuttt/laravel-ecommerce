<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

/**
 * Session hanya menyimpan jumlah per produk. Nama, harga, dan stok selalu
 * dibaca dari database supaya keranjang tidak menampilkan data basi.
 */
class Cart
{
    private const SESSION_KEY = 'cart_quantities';

    public function __construct(private readonly Session $session) {}

    /**
     * @return Collection<int, CartLine>
     */
    public function lines(bool $lockForUpdate = false): Collection
    {
        $quantities = $this->quantities();

        if ($quantities === []) {
            return new Collection;
        }

        return Product::query()
            ->visible()
            ->whereKey(array_keys($quantities))
            ->orderBy('id')
            ->when($lockForUpdate, fn ($query) => $query->lockForUpdate())
            ->get()
            ->toBase()
            ->map(fn (Product $product) => new CartLine($product, $quantities[$product->id]));
    }

    public function quantityOf(Product $product): int
    {
        return $this->quantities()[$product->id] ?? 0;
    }

    public function count(): int
    {
        return array_sum($this->quantities());
    }

    public function put(Product $product, int $quantity): void
    {
        $this->session->put(self::SESSION_KEY, [...$this->quantities(), $product->id => $quantity]);
    }

    public function remove(string $productId): void
    {
        $quantities = $this->quantities();
        unset($quantities[$productId]);

        $this->session->put(self::SESSION_KEY, $quantities);
    }

    public function clear(): void
    {
        $this->session->forget(self::SESSION_KEY);
    }

    /**
     * @return array<string, int>
     */
    private function quantities(): array
    {
        return $this->session->get(self::SESSION_KEY, []);
    }
}
