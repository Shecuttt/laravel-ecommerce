@props(['product'])

<div class="group relative flex flex-col bg-card border border-border rounded-xl overflow-hidden shadow-xs hover:shadow-md transition-shadow">
    <div class="h-60 w-full overflow-hidden bg-muted group-hover:opacity-90 transition-opacity flex items-center justify-center">
        <x-product-image :product="$product" class="h-full w-full" />
    </div>
    <div class="p-6 grow flex flex-col justify-between">
        <div>
            <span class="text-sm text-muted-foreground">{{ $product->category->name }}</span>
            <h3 class="text-lg font-bold text-foreground mt-1">
                <a href="{{ route('product.show', $product->slug) }}">
                    <span aria-hidden="true" class="absolute inset-0"></span>
                    {{ $product->name }}
                </a>
            </h3>
        </div>
        <div class="mt-4 flex items-center justify-between">
            <span class="text-xl font-extrabold text-foreground"><x-price :amount="$product->price" /></span>
            <span class="text-sm {{ $product->stock > 0 ? 'text-green-600' : 'text-destructive' }} font-medium">
                {{ $product->stock > 0 ? 'Tersedia' : 'Stok habis' }}
            </span>
        </div>
    </div>
</div>
