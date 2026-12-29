<?php

use App\Models\Category;
use App\Models\Product;

test('all public pages render', function () {
    $product = Product::factory()->create(['price' => 82000]);
    Product::factory()->for($product->category)->create();

    $this->get(route('home'))->assertOk()->assertSee($product->name);
    $this->get(route('products'))->assertOk()->assertSee('82.000');
    $this->get(route('product.show', $product->slug))->assertOk()->assertSee($product->name);
});

test('inactive products and products in inactive categories are hidden', function () {
    $inactive = Product::factory()->create(['is_active' => false]);
    $orphaned = Product::factory()->for(Category::factory()->state(['is_active' => false]))->create();

    foreach ([$inactive, $orphaned] as $product) {
        $this->get(route('products'))->assertDontSee($product->name);
        $this->get(route('product.show', $product->slug))->assertNotFound();
        $this->post(route('cart.add', $product->id), ['quantity' => 1])->assertNotFound();
    }
});

test('products can be filtered by category and search', function () {
    $rice = Product::factory()->create(['name' => 'Beras Merah']);
    $tea = Product::factory()->create(['name' => 'Teh Hijau']);

    $this->get(route('products', ['search' => 'beras']))->assertSee('Beras Merah')->assertDontSee('Teh Hijau');
    $this->get(route('products', ['category' => $tea->category->slug]))->assertSee('Teh Hijau')->assertDontSee('Beras Merah');
});

test('malformed search input does not crash the page', function () {
    $this->get('/products?search[]=x')->assertRedirect();
});
