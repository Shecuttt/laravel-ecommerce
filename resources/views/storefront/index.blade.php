@extends('layouts.storefront')

@section('title', 'Belanja Kebutuhan Harian')

@section('content')
<!-- Hero Section -->
<div class="bg-primary text-primary-foreground py-24 sm:py-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col items-center text-center">
        <h1 class="text-4xl font-extrabold tracking-tight text-primary-foreground sm:text-5xl lg:text-6xl">
            Belanja kebutuhan dapur dari rumah
        </h1>
        <p class="mt-6 max-w-2xl text-xl text-primary-foreground/80">
            Beras, sayur, buah, dan bumbu. Pesan sekarang, bayar saat barang sampai.
        </p>
        <div class="mt-10 flex space-x-4">
            <a href="{{ route('products') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-semibold rounded-md text-accent-foreground bg-accent hover:bg-accent/90 transition-all shadow-lg shadow-accent/20">
                Belanja Sekarang
            </a>
            <a href="#categories" class="inline-flex items-center justify-center px-6 py-3 border border-primary-foreground/30 text-base font-semibold rounded-md text-primary-foreground hover:bg-primary-foreground/10 transition-colors">
                Lihat Kategori
            </a>
        </div>
    </div>
</div>

<!-- Categories Section -->
<div id="categories" class="bg-card py-16 border-b border-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-foreground tracking-tight">Kategori Pilihan</h2>
        
        <div class="mt-8 grid grid-cols-2 gap-y-10 gap-x-6 sm:grid-cols-3 lg:grid-cols-4 xl:gap-x-8">
            @forelse($categories as $category)
                <a href="{{ route('products', ['category' => $category->slug]) }}" class="group relative flex flex-col overflow-hidden rounded-lg border border-border bg-background p-6 hover:shadow-md transition-all">
                    <h3 class="text-lg font-bold text-foreground group-hover:text-primary transition-colors">
                        {{ $category->name }}
                    </h3>
                    <p class="mt-2 text-sm text-muted-foreground">
                        {{ Str::limit($category->description, 60) }}
                    </p>
                    <span class="mt-4 text-xs font-semibold text-primary inline-flex items-center space-x-1">
                        <span>Lihat produk</span>
                        <svg class="w-3.5 h-3.5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </span>
                </a>
            @empty
                <div class="col-span-full py-8 text-center text-muted-foreground">
                    Kategori tidak ditemukan.
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Latest Products Section -->
<div class="bg-background py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-extrabold text-foreground tracking-tight">Produk Terbaru</h2>
            <a href="{{ route('products') }}" class="text-primary font-semibold hover:text-primary/80 text-sm inline-flex items-center space-x-1 transition-colors">
                <span>Lihat semua</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
            @forelse($products as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="col-span-full py-12 text-center text-muted-foreground">
                    Belum ada produk.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
