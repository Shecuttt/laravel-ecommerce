<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use App\Support\CartLine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly Cart $cart) {}

    public function show(): View
    {
        $lines = $this->cart->lines();

        return view('storefront.cart', [
            'lines' => $lines,
            'total' => $lines->sum(fn (CartLine $line) => $line->subtotal()),
        ]);
    }

    public function store(Request $request, string $productId): RedirectResponse
    {
        $product = $this->findProduct($productId);

        $this->putInCart($product, $this->cart->quantityOf($product) + $this->validQuantity($request));

        return redirect()->route('cart')->with('success', "{$product->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, string $productId): RedirectResponse
    {
        $this->putInCart($this->findProduct($productId), $this->validQuantity($request));

        return redirect()->route('cart');
    }

    public function destroy(string $productId): RedirectResponse
    {
        $this->cart->remove($productId);

        return redirect()->route('cart')->with('success', 'Produk dihapus dari keranjang.');
    }

    private function findProduct(string $id): Product
    {
        return Product::query()->visible()->findOrFail($id);
    }

    private function validQuantity(Request $request): int
    {
        $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:999']]);

        return $request->integer('quantity');
    }

    private function putInCart(Product $product, int $quantity): void
    {
        if ($quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Stok {$product->name} hanya tersedia {$product->stock}.",
            ]);
        }

        $this->cart->put($product, $quantity);
    }
}
