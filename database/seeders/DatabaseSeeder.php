<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Nama kategori => [deskripsi, [nama produk, harga, stok]...].
     */
    private const CATALOG = [
        'Beras & Sembako' => ['Bahan pokok untuk stok dapur.', [
            ['Beras Pandan Wangi 5 kg', 82000, 40],
            ['Minyak Goreng 2 L', 38500, 60],
            ['Gula Pasir 1 kg', 18000, 80],
            ['Telur Ayam Negeri 1 kg', 29500, 35],
        ]],
        'Sayur & Buah' => ['Sayur dan buah segar.', [
            ['Bayam Hijau 250 g', 5000, 30],
            ['Tomat Merah 500 g', 9000, 25],
            ['Pisang Cavendish 1 kg', 24000, 20],
            ['Jeruk Medan 1 kg', 32000, 18],
        ]],
        'Bumbu Dapur' => ['Bumbu segar dan kering.', [
            ['Bawang Merah 250 g', 12500, 45],
            ['Bawang Putih 250 g', 11000, 45],
            ['Cabai Rawit Merah 100 g', 8500, 0],
        ]],
        'Minuman' => ['Teh, kopi, susu, dan air mineral.', [
            ['Teh Celup Isi 25', 7500, 70],
            ['Kopi Bubuk 200 g', 21000, 50],
            ['Susu UHT Full Cream 1 L', 19500, 48],
        ]],
    ];

    public function run(): void
    {
        // Kredensial ini ada di repositori, jadi jangan pernah dibuat di production.
        if (app()->isLocal()) {
            User::query()->firstOrNew(['email' => 'atmin@mail.com'])->forceFill([
                'name' => 'Admin User',
                'password' => 'atmin',
                'email_verified_at' => now(),
                'is_admin' => true,
            ])->save();
        }

        $this->call(DeliveryAreaSeeder::class);

        foreach (self::CATALOG as $categoryName => [$description, $products]) {
            $category = Category::query()->firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'description' => $description],
            );

            foreach ($products as [$name, $price, $stock]) {
                $category->products()->firstOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name, 'price' => $price, 'stock' => $stock],
                );
            }
        }
    }
}
