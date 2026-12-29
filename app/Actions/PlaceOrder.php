<?php

namespace App\Actions;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\User;
use App\Support\Cart;
use App\Support\CartLine;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PlaceOrder
{
    public function __construct(private readonly Cart $cart) {}

    /**
     * @param  array{recipient_name: string, phone: string, shipping_address: string}  $shipping
     * @param  int  $expectedTotal  Total yang dilihat pelanggan saat menekan tombol pesan.
     *
     * @throws ValidationException
     */
    public function handle(User $user, array $shipping, int $expectedTotal): Order
    {
        $order = DB::transaction(function () use ($user, $shipping, $expectedTotal) {
            $lines = $this->cart->lines(lockForUpdate: true);
            $total = $lines->sum(fn (CartLine $line) => $line->subtotal());

            foreach ($lines as $line) {
                if ($line->exceedsStock()) {
                    $this->reject("Stok {$line->product->name} tersisa {$line->product->stock}. Sesuaikan jumlahnya untuk melanjutkan.");
                }
            }

            if ($lines->isEmpty() || $total !== $expectedTotal) {
                $this->reject('Harga atau ketersediaan produk berubah. Periksa kembali keranjang Anda.');
            }

            $order = $user->orders()->create([
                ...$shipping,
                'total_amount' => $total,
                'status' => OrderStatus::Pending,
                'payment_status' => PaymentStatus::Pending,
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line->product->id,
                    'product_name' => $line->product->name,
                    'quantity' => $line->quantity,
                    'unit_price' => $line->product->price,
                ]);

                $line->product->decrement('stock', $line->quantity);
            }

            return $order;
        }, attempts: 3);

        $this->cart->clear();

        return $order;
    }

    private function reject(string $message): never
    {
        throw ValidationException::withMessages(['cart' => $message])->redirectTo(route('cart'));
    }
}
