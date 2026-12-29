<?php

namespace App\Http\Controllers;

use App\Actions\PlaceOrder;
use App\Http\Requests\CheckoutRequest;
use App\Models\DeliveryArea;
use App\Support\Cart;
use App\Support\CartLine;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Cart $cart): View|RedirectResponse
    {
        $lines = $cart->lines();

        if ($lines->isEmpty()) {
            return redirect()->route('products')->with('error', 'Keranjang Anda masih kosong.');
        }

        return view('storefront.checkout', [
            'lines' => $lines,
            'deliveryAreas' => DeliveryArea::query()->active()->orderBy('name')->get(),
            'subtotal' => $lines->sum(fn (CartLine $line) => $line->subtotal()),
        ]);
    }

    public function store(CheckoutRequest $request, PlaceOrder $placeOrder): RedirectResponse
    {
        $order = $placeOrder->handle(
            $request->user(),
            $request->safe()->only(['recipient_name', 'phone', 'shipping_address']),
            $request->string('delivery_area_id')->toString(),
            $request->integer('expected_total'),
        );

        return redirect()->route('order.confirmation', $order->id);
    }
}
