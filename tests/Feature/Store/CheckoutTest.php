<?php

use App\Enums\OrderStatus;
use App\Models\DeliveryArea;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\Cart;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->product = Product::factory()->create(['name' => 'Beras 5 kg', 'price' => 80000, 'stock' => 10]);

    $this->area = DeliveryArea::factory()->create(['name' => 'Coblong', 'shipping_fee' => 8000]);

    $this->actingAs($this->user)->post(route('cart.add', $this->product->id), ['quantity' => 2]);
});

function checkoutData(array $overrides = []): array
{
    return [
        'recipient_name' => 'Siti',
        'phone' => '0812-3456-7890',
        'shipping_address' => 'Jl. Melati 1, Bandung',
        'delivery_area_id' => test()->area->id,
        'expected_total' => 168000,
        ...$overrides,
    ];
}

test('guests must log in before checking out', function () {
    auth()->logout();

    $this->get(route('checkout'))->assertRedirect(route('login'));
});

test('placing an order stores it, reduces stock and empties the cart', function () {
    $this->get(route('checkout'))->assertOk()->assertSee('160.000')->assertSee('Coblong');

    $response = $this->post(route('checkout.store'), checkoutData());

    $order = Order::sole();
    $response->assertRedirect(route('order.confirmation', $order->id));

    expect($order)
        ->user_id->toBe($this->user->id)
        ->total_amount->toBe(168000)
        ->shipping_fee->toBe(8000)
        ->delivery_area_name->toBe('Coblong')
        ->status->toBe(OrderStatus::Pending)
        ->phone->toBe('081234567890')
        ->and($order->items()->sole())->quantity->toBe(2)->unit_price->toBe(80000)
        ->and($this->product->refresh()->stock)->toBe(8)
        ->and(app(Cart::class)->count())->toBe(0);

    $this->get(route('order.confirmation', $order->id))->assertOk()->assertSeeInOrder(['Beras 5 kg', '160.000', '8.000', '168.000']);
    $this->get(route('dashboard'))->assertOk()->assertSee('Menunggu');
});

test('nothing is saved when any product runs out of stock', function () {
    $other = Product::factory()->create(['price' => 5000]);
    $this->post(route('cart.add', $other->id), ['quantity' => 1]);
    $this->product->update(['stock' => 1]);

    $this->post(route('checkout.store'), checkoutData(['expected_total' => 173000]))
        ->assertRedirect(route('cart'))
        ->assertSessionHasErrors('cart');

    expect(Order::count())->toBe(0)
        ->and($other->refresh()->stock)->toBe(10)
        ->and(app(Cart::class)->count())->toBe(3);

    $this->get(route('cart'))->assertSee('Stok tersisa 1');
});

test('the customer must confirm again when the price changed', function () {
    $this->product->update(['price' => 90000]);

    $this->post(route('checkout.store'), checkoutData())->assertRedirect(route('cart'))->assertSessionHasErrors('cart');

    expect(Order::count())->toBe(0);
});

test('submitting twice creates one order', function () {
    $this->post(route('checkout.store'), checkoutData());
    $this->post(route('checkout.store'), checkoutData())->assertRedirect(route('cart'));

    expect(Order::count())->toBe(1);
});

test('shipping details are validated', function (string $field, string $value) {
    $this->post(route('checkout.store'), checkoutData([$field => $value]))->assertSessionHasErrors($field);
})->with([
    ['recipient_name', ''],
    ['phone', '12345'],
    ['shipping_address', ''],
]);

test('customers cannot see orders of other customers', function () {
    $this->get(route('order.confirmation', Order::factory()->create()->id))->assertNotFound();
});

test('order history survives product and account deletion', function () {
    $this->post(route('checkout.store'), checkoutData());

    $this->product->delete();
    $this->get(route('dashboard'))->assertOk()->assertSee('Beras 5 kg');

    $this->user->delete();
    expect(Order::sole())->user_id->toBeNull()->recipient_name->toBe('Siti');
});

test('orders outside the active delivery areas are refused', function () {
    $this->post(route('checkout.store'), checkoutData(['delivery_area_id' => '']))->assertSessionHasErrors('delivery_area_id');

    $this->area->update(['is_active' => false]);
    $this->post(route('checkout.store'), checkoutData())->assertSessionHasErrors('delivery_area_id');
    $this->get(route('checkout'))->assertOk()->assertDontSee('Coblong')->assertSee('Pengiriman sedang tidak tersedia');

    expect(Order::count())->toBe(0);
});

test('the customer must confirm again when the shipping fee changed', function () {
    $this->area->update(['shipping_fee' => 20000]);

    $this->post(route('checkout.store'), checkoutData())->assertRedirect(route('cart'))->assertSessionHasErrors('cart');

    expect(Order::count())->toBe(0);
});

test('past orders keep their delivery area and fee', function () {
    $this->post(route('checkout.store'), checkoutData());

    $this->area->update(['name' => 'Dago', 'shipping_fee' => 20000]);
    $this->area->delete();

    expect(Order::sole())->delivery_area_name->toBe('Coblong')->shipping_fee->toBe(8000)->total_amount->toBe(168000);
});
