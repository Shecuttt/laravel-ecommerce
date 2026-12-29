<?php

use App\Models\Product;
use App\Support\Cart;

test('adding the same product twice accumulates its quantity', function () {
    $product = Product::factory()->create(['price' => 10000]);

    $this->post(route('cart.add', $product->id), ['quantity' => 2])->assertRedirect(route('cart'));
    $this->post(route('cart.add', $product->id), ['quantity' => 3]);

    expect(app(Cart::class)->count())->toBe(5);
    $this->get(route('cart'))->assertOk()->assertSee('50.000');
});

test('invalid quantities are rejected', function (mixed $quantity) {
    $product = Product::factory()->create();

    $this->post(route('cart.add', $product->id), ['quantity' => $quantity])->assertSessionHasErrors('quantity');

    expect(app(Cart::class)->count())->toBe(0);
})->with([-5, 0, 'abc', 1.5, null]);

test('the cart cannot hold more than the available stock', function () {
    $product = Product::factory()->create(['stock' => 3]);

    $this->post(route('cart.add', $product->id), ['quantity' => 2]);
    $this->post(route('cart.add', $product->id), ['quantity' => 2])->assertSessionHasErrors('quantity');
    $this->patch(route('cart.update', $product->id), ['quantity' => 4])->assertSessionHasErrors('quantity');

    expect(app(Cart::class)->count())->toBe(2);
});

test('quantity can be changed and products removed', function () {
    $product = Product::factory()->create();
    $this->post(route('cart.add', $product->id), ['quantity' => 5]);

    $this->patch(route('cart.update', $product->id), ['quantity' => 2]);
    expect(app(Cart::class)->count())->toBe(2);

    $this->delete(route('cart.remove', $product->id));
    expect(app(Cart::class)->count())->toBe(0);
});

test('the cart shows the current price', function () {
    $product = Product::factory()->create(['price' => 10000]);
    $this->post(route('cart.add', $product->id), ['quantity' => 1]);

    $product->update(['price' => 12000]);

    $this->get(route('cart'))->assertSee('12.000')->assertDontSee('10.000');
});
