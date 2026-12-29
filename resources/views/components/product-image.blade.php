@props(['product'])

@if ($product->image_url)
    <img src="{{ Storage::disk('public')->url($product->image_url) }}" alt="{{ $product->name }}" {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <svg role="img" aria-label="Gambar {{ $product->name }} belum tersedia" class="h-1/3 max-h-24 w-1/3 max-w-24 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
@endif
