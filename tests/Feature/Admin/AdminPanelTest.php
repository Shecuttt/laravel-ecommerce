<?php

use App\Enums\OrderStatus;
use App\Filament\Resources\Categories\Pages\EditCategory;
use App\Filament\Resources\DeliveryAreas\Pages\CreateDeliveryArea;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Models\Category;
use App\Models\DeliveryArea;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Livewire\Livewire;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
    $this->actingAs($this->admin);
});

function orderFor(Product $product, int $quantity, OrderStatus $status = OrderStatus::Pending): Order
{
    $order = Order::factory()->create(['status' => $status]);
    $order->items()->create([
        'product_id' => $product->id,
        'product_name' => $product->name,
        'quantity' => $quantity,
        'unit_price' => $product->price,
    ]);

    return $order;
}

test('customers cannot open the panel', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
});

test('admins can open every resource', function (string $path) {
    orderFor(Product::factory()->create(), 1);

    $this->get("/admin/{$path}")->assertOk();
})->with(['', 'orders', 'products', 'categories', 'users', 'delivery-areas', 'delivery-areas/create', 'products/create', 'users/create']);

test('the make-admin command grants access', function () {
    $user = User::factory()->create();

    $this->artisan('user:make-admin', ['email' => $user->email])->assertSuccessful();
    $this->artisan('user:make-admin', ['email' => 'none@example.com'])->assertFailed();

    expect($user->refresh()->is_admin)->toBeTrue();
});

test('cancelling an order returns its stock once', function () {
    $product = Product::factory()->create(['stock' => 8]);
    $order = orderFor($product, 2);

    Livewire::test(EditOrder::class, ['record' => $order->id])
        ->fillForm(['status' => 'cancelled'])
        ->call('save')
        ->assertHasNoFormErrors()
        ->call('save');

    expect($order->refresh()->status)->toBe(OrderStatus::Cancelled)
        ->and($product->refresh()->stock)->toBe(10);
});

test('an order cannot skip or reverse its status', function (OrderStatus $from, string $to) {
    $order = orderFor(Product::factory()->create(), 1, $from);

    Livewire::test(EditOrder::class, ['record' => $order->id])
        ->fillForm(['status' => $to])
        ->call('save')
        ->assertHasFormErrors(['status']);

    expect($order->refresh()->status)->toBe($from);
})->with([
    [OrderStatus::Pending, 'delivered'],
    [OrderStatus::Delivered, 'cancelled'],
    [OrderStatus::Cancelled, 'pending'],
]);

test('payment and shipping details can be updated', function () {
    $order = orderFor(Product::factory()->create(), 1);

    Livewire::test(EditOrder::class, ['record' => $order->id])
        ->fillForm(['status' => 'processing', 'payment_status' => 'paid', 'recipient_name' => 'Budi'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($order->refresh())
        ->status->toBe(OrderStatus::Processing)
        ->payment_status->value->toBe('paid')
        ->recipient_name->toBe('Budi');
});

test('product price and stock cannot be negative', function () {
    Livewire::test(CreateProduct::class)
        ->fillForm(['name' => 'Beras', 'slug' => 'beras', 'category_id' => Category::factory()->create()->id, 'price' => -1, 'stock' => -1])
        ->call('create')
        ->assertHasFormErrors(['price', 'stock']);
});

test('a category that still has products cannot be deleted', function () {
    $product = Product::factory()->create();

    Livewire::test(EditCategory::class, ['record' => $product->category_id])->assertActionHidden(DeleteAction::class);
    Livewire::test(EditCategory::class, ['record' => Category::factory()->create()->id])->assertActionVisible(DeleteAction::class);
});

test('admins can create other admins but not delete themselves', function () {
    Livewire::test(CreateUser::class)
        ->fillForm(['name' => 'Budi', 'email' => 'budi@example.com', 'password' => 'rahasia123', 'is_admin' => true])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(User::firstWhere('email', 'budi@example.com')->is_admin)->toBeTrue();

    Livewire::test(EditUser::class, ['record' => $this->admin->id])->assertActionHidden(DeleteAction::class);
});

test('delivery areas need a unique name and a non-negative fee', function () {
    DeliveryArea::factory()->create(['name' => 'Coblong']);

    Livewire::test(CreateDeliveryArea::class)
        ->fillForm(['name' => 'Coblong', 'shipping_fee' => -1])
        ->call('create')
        ->assertHasFormErrors(['name', 'shipping_fee'])
        ->fillForm(['name' => 'Sukajadi', 'shipping_fee' => 0])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(DeliveryArea::firstWhere('name', 'Sukajadi'))->shipping_fee->toBe(0)->is_active->toBeTrue();
});
