@extends('layouts.storefront')

@section('title', 'Pembayaran')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-extrabold tracking-tight text-foreground mb-8">Pembayaran</h1>

    <div class="lg:grid lg:grid-cols-12 lg:gap-x-12"
        x-data="{
            areaId: @js(old('delivery_area_id', '')),
            fees: @js($deliveryAreas->pluck('shipping_fee', 'id')),
            subtotal: @js($subtotal),
            get fee() { return this.fees[this.areaId] },
            get total() { return this.subtotal + (this.fee ?? 0) },
            rupiah(amount) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(amount)
            },
        }">
        <!-- Billing / Shipping Form -->
        <div class="lg:col-span-7">
            <div class="bg-card border border-border rounded-xl p-6 shadow-xs">
                <h2 class="text-xl font-bold text-foreground mb-6 border-b border-border pb-4">Informasi Pengiriman</h2>
                
                <form action="{{ route('checkout.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <input type="hidden" name="expected_total" value="{{ $subtotal }}" :value="total">

                    <div>
                        <label for="recipient_name" class="block text-sm font-semibold text-muted-foreground">Nama Penerima</label>
                        <input type="text" name="recipient_name" id="recipient_name" value="{{ old('recipient_name', Auth::user()->name) }}" required autocomplete="name"
                            class="mt-1 block w-full rounded-md border-border bg-background shadow-xs focus:border-primary focus:ring-primary sm:text-sm @error('recipient_name') border-destructive @enderror">
                        @error('recipient_name')
                            <p class="mt-1 text-sm text-destructive">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-semibold text-muted-foreground">Nomor HP</label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="081234567890"
                            class="mt-1 block w-full rounded-md border-border bg-background shadow-xs focus:border-primary focus:ring-primary sm:text-sm @error('phone') border-destructive @enderror">
                        @error('phone')
                            <p class="mt-1 text-sm text-destructive">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="delivery_area_id" class="block text-sm font-semibold text-muted-foreground">Kecamatan</label>
                        <select name="delivery_area_id" id="delivery_area_id" x-model="areaId" required
                            class="mt-1 block w-full rounded-md border-border bg-background shadow-xs focus:border-primary focus:ring-primary sm:text-sm @error('delivery_area_id') border-destructive @enderror">
                            <option value="">Pilih kecamatan</option>
                            @foreach ($deliveryAreas as $area)
                                <option value="{{ $area->id }}" @selected(old('delivery_area_id') === $area->id)>{{ $area->name }} (ongkir <x-price :amount="$area->shipping_fee" />)</option>
                            @endforeach
                        </select>
                        @if ($deliveryAreas->isEmpty())
                            <p class="mt-1 text-sm text-destructive">Pengiriman sedang tidak tersedia. Silakan coba lagi nanti.</p>
                        @endif
                        @error('delivery_area_id')
                            <p class="mt-1 text-sm text-destructive">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="shipping_address" class="block text-sm font-semibold text-muted-foreground">Alamat Lengkap Pengiriman</label>
                        <textarea name="shipping_address" id="shipping_address" rows="4" required
                            placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, patokan"
                            class="mt-1 block w-full rounded-md border-border bg-background shadow-xs focus:border-primary focus:ring-primary sm:text-sm @error('shipping_address') border-destructive @enderror">{{ old('shipping_address') }}</textarea>
                        @error('shipping_address')
                            <p class="mt-1 text-sm text-destructive">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="bg-muted p-4 rounded-lg border border-border">
                        <p class="text-sm font-bold text-foreground">Bayar di Tempat (COD)</p>
                        <p class="mt-1 text-sm text-muted-foreground">Bayar tunai kepada kurir saat pesanan tiba.</p>
                    </div>

                    <button type="submit" @disabled($deliveryAreas->isEmpty()) class="disabled:opacity-50 w-full inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-semibold rounded-md text-primary-foreground bg-primary hover:bg-primary/90 transition-all shadow-lg shadow-primary/20">
                        <span>Buat Pesanan (<span x-text="rupiah(total)"><x-price :amount="$subtotal" /></span>)</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="mt-10 lg:mt-0 lg:col-span-5">
            <div class="bg-card border border-border rounded-xl p-6 shadow-xs sticky top-24">
                <h2 class="text-lg font-bold text-foreground border-b border-border pb-4 mb-4">Produk dalam Pesanan</h2>
                
                <div class="flow-root">
                    <ul class="-my-4 divide-y divide-border">
                        @foreach($lines as $line)
                            <li class="py-4 flex">
                                <div class="shrink-0 w-16 h-16 bg-muted rounded-md overflow-hidden flex items-center justify-center border border-border">
                                    <x-product-image :product="$line->product" class="h-full w-full" />
                                </div>
                                <div class="ml-4 flex-1 flex flex-col justify-between">
                                    <div class="flex items-start justify-between">
                                        <h4 class="text-sm font-semibold text-foreground">{{ $line->product->name }}</h4>
                                        <p class="ml-4 text-sm font-bold text-foreground"><x-price :amount="$line->subtotal()" /></p>
                                    </div>
                                    <div class="flex-1 flex items-end justify-between text-xs text-muted-foreground">
                                        <p>Jumlah {{ $line->quantity }} @ <x-price :amount="$line->product->price" /></p>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="mt-6 border-t border-border pt-6 space-y-4">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-muted-foreground">Subtotal</span>
                        <span class="font-semibold"><x-price :amount="$subtotal" /></span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-muted-foreground">Pengiriman</span>
                        <span class="font-semibold" x-text="fee === undefined ? 'Pilih kecamatan' : rupiah(fee)">Pilih kecamatan</span>
                    </div>
                    <div class="border-t border-border pt-4 flex items-center justify-between text-base font-extrabold text-foreground">
                        <span>Total</span>
                        <span x-text="rupiah(total)"><x-price :amount="$subtotal" /></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
