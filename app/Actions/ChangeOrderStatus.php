<?php

namespace App\Actions;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use DomainException;
use Illuminate\Support\Facades\DB;

class ChangeOrderStatus
{
    public function handle(Order $order, OrderStatus $status): void
    {
        DB::transaction(function () use ($order, $status) {
            // Status dibaca ulang di bawah lock agar dua pembatalan bersamaan tidak mengembalikan stok dua kali.
            $current = Order::query()->lockForUpdate()->findOrFail($order->id)->status;

            if ($current === $status) {
                return;
            }

            if (! in_array($status, $current->nextStatuses(), true)) {
                throw new DomainException("Pesanan {$current->getLabel()} tidak bisa diubah menjadi {$status->getLabel()}.");
            }

            if ($status === OrderStatus::Cancelled) {
                foreach ($order->items()->whereNotNull('product_id')->orderBy('product_id')->get() as $item) {
                    Product::query()->whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => $status]);
        }, attempts: 3);
    }
}
