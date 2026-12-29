@extends('layouts.storefront')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-extrabold tracking-tight text-foreground mb-8">Keranjang Belanja</h1>

    @foreach ($errors->all() as $message)
        <p role="alert" class="mb-4 rounded-md bg-destructive/10 p-4 text-sm font-medium text-destructive">{{ $message }}</p>
    @endforeach

    @if($lines->isEmpty())
        <div class="text-center py-16 bg-card rounded-2xl border border-border p-8 shadow-xs">
            <svg class="mx-auto h-16 w-16 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            <h2 class="mt-4 text-xl font-bold text-foreground">Keranjang belanja Anda kosong</h2>
            <p class="mt-2 text-sm text-muted-foreground">Silakan tambahkan produk ke keranjang belanja terlebih dahulu.</p>
            <div class="mt-6">
                <a href="{{ route('products') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-sm font-semibold rounded-md text-primary-foreground bg-primary hover:bg-primary/90 transition-colors">
                    Lanjutkan Belanja
                </a>
            </div>
        </div>
    @else
        <div class="lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start">
            <!-- Cart Items -->
            <div class="lg:col-span-8 space-y-4">
                @foreach($lines as $line)
                    <div class="flex items-center bg-card border border-border p-4 rounded-xl shadow-xs">
                        <div class="w-20 h-20 bg-muted rounded-lg shrink-0 flex items-center justify-center overflow-hidden border border-border">
                            <x-product-image :product="$line->product" class="h-full w-full" />
                        </div>
                        <div class="ml-4 grow flex flex-col sm:flex-row sm:justify-between">
                            <div>
                                <h3 class="text-base font-bold text-foreground">{{ $line->product->name }}</h3>
                                <p class="mt-1 text-sm text-muted-foreground"><x-price :amount="$line->product->price" /> per item</p>
                                @if ($line->exceedsStock())
                                    <p class="mt-1 text-sm font-medium text-destructive">{{ $line->product->stock > 0 ? "Stok tersisa {$line->product->stock}" : 'Stok habis' }}</p>
                                @endif
                            </div>
                            <div class="mt-4 sm:mt-0 flex items-center justify-between sm:space-x-6">
                                <form action="{{ route('cart.update', $line->product->id) }}" method="POST" x-data class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label for="quantity-{{ $line->product->id }}" class="text-sm text-muted-foreground">Jumlah</label>
                                    <input id="quantity-{{ $line->product->id }}" type="number" name="quantity" min="1" max="{{ $line->product->stock }}" value="{{ $line->quantity }}" required
                                        @change="$el.form.requestSubmit()"
                                        class="w-20 rounded-md border-border bg-background py-1.5 text-sm focus:border-primary focus:ring-primary">
                                    <noscript><button type="submit" class="text-sm font-semibold text-primary">Ubah</button></noscript>
                                </form>
                                <div class="text-right">
                                    <span class="text-base font-extrabold text-foreground"><x-price :amount="$line->subtotal()" /></span>
                                </div>
                                <form action="{{ route('cart.remove', $line->product->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Hapus {{ $line->product->name }}" class="text-destructive hover:text-destructive/80 p-1 rounded-md hover:bg-destructive/10 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Order Summary -->
            <div class="mt-10 lg:mt-0 lg:col-span-4 bg-card border border-border rounded-xl p-6 shadow-xs sticky top-24">
                <h2 class="text-lg font-bold text-foreground border-b border-border pb-4">Ringkasan Pesanan</h2>
                <div class="mt-4 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-muted-foreground">Subtotal</span>
                        <span class="font-bold"><x-price :amount="$total" /></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-muted-foreground">Pengiriman</span>
                        <span class="text-green-600 dark:text-green-400 font-semibold">Gratis</span>
                    </div>
                    <div class="border-t border-border pt-4 flex items-center justify-between text-base font-extrabold text-foreground">
                        <span>Total</span>
                        <span><x-price :amount="$total" /></span>
                    </div>
                </div>
                <div class="mt-6">
                    <a href="{{ route('checkout') }}" class="w-full inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-semibold rounded-md text-primary-foreground bg-primary hover:bg-primary/90 transition-colors shadow-lg shadow-primary/20">
                        Lanjutkan ke Pembayaran
                    </a>
                </div>
                <div class="mt-4 text-center">
                    <a href="{{ route('products') }}" class="text-sm font-semibold text-primary hover:text-primary/80 inline-flex items-center space-x-1 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        <span>Kembali Belanja</span>
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
