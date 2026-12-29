@extends('layouts.storefront')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumbs -->
    <nav class="flex mb-8 text-sm font-medium text-muted-foreground">
        <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
        <svg class="w-4 h-4 mx-2 text-muted-foreground/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <a href="{{ route('products') }}" class="hover:text-primary transition-colors">Produk</a>
        <svg class="w-4 h-4 mx-2 text-muted-foreground/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <a href="{{ route('products', ['category' => $product->category->slug]) }}" class="hover:text-primary transition-colors">{{ $product->category->name }}</a>
    </nav>

    <!-- Product Layout -->
    <div class="lg:grid lg:grid-cols-2 lg:gap-x-12">
        <!-- Image Area -->
        <div class="flex items-center justify-center bg-muted rounded-2xl p-8 border border-border min-h-[400px]">
            <x-product-image :product="$product" class="max-h-[500px] w-auto rounded-lg" />
        </div>

        <!-- Info Area -->
        <div class="mt-10 lg:mt-0 lg:pl-8 flex flex-col justify-between">
            <div>
                <span class="text-sm font-bold uppercase tracking-wider text-primary">
                    {{ $product->category->name }}
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-foreground mt-2">
                    {{ $product->name }}
                </h1>
                
                <div class="mt-6 flex items-center justify-between border-b border-border pb-6">
                    <span class="text-3xl font-extrabold text-foreground">
                        <x-price :amount="$product->price" />
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $product->stock > 0 ? 'bg-green-100 text-green-800 dark:bg-green-950/20 dark:text-green-400' : 'bg-destructive/10 text-destructive' }}">
                        {{ $product->stock > 0 ? 'Stok Tersedia (' . $product->stock . ')' : 'Stok Habis' }}
                    </span>
                </div>

                <div class="mt-6">
                    <h3 class="text-sm font-bold text-foreground uppercase tracking-wider">Deskripsi Produk</h3>
                    <div class="mt-4 text-muted-foreground space-y-4 leading-relaxed">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                </div>
            </div>

            <!-- Action Area -->
            <div class="mt-10 pt-8 border-t border-border">
                @if($product->stock > 0)
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex flex-col sm:flex-row sm:items-center space-y-4 sm:space-y-0 sm:space-x-4">
                        @csrf
                        <div class="w-32">
                            <label for="quantity" class="sr-only">Jumlah</label>
                            <div class="relative rounded-md shadow-xs">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-muted-foreground text-sm font-medium">Qty</span>
                                <input type="number" name="quantity" id="quantity" min="1" max="{{ $product->stock }}" value="1"
                                    class="focus:ring-primary focus:border-primary block w-full pl-12 pr-3 py-2.5 sm:text-sm border-border bg-background rounded-md">
                            </div>
                        </div>
                        <button type="submit" class="grow inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-semibold rounded-md text-primary-foreground bg-primary hover:bg-primary/90 transition-all shadow-lg shadow-primary/20">
                            Tambah ke Keranjang
                        </button>
                    </form>
                    @error('quantity')
                        <p class="mt-3 text-sm text-destructive">{{ $message }}</p>
                    @enderror
                @else
                    <button disabled class="w-full inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-semibold rounded-md text-muted-foreground bg-muted cursor-not-allowed">
                        Stok Habis
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <div class="mt-24 border-t border-border pt-16">
            <h2 class="text-2xl font-extrabold text-foreground tracking-tight">Produk Terkait</h2>
            <div class="mt-8 grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                @foreach($relatedProducts as $related)
                    <x-product-card :product="$related" />
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
