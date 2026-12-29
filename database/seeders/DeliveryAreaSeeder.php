<?php

namespace Database\Seeders;

use App\Models\DeliveryArea;
use Illuminate\Database\Seeder;

class DeliveryAreaSeeder extends Seeder
{
    /**
     * Data contoh. Sesuaikan wilayah dan ongkirnya lewat panel admin.
     */
    private const AREAS = [
        'Coblong' => 8000,
        'Sukajadi' => 10000,
        'Lengkong' => 12000,
        'Buahbatu' => 15000,
    ];

    public function run(): void
    {
        foreach (self::AREAS as $name => $fee) {
            DeliveryArea::query()->firstOrCreate(['name' => $name], ['shipping_fee' => $fee]);
        }
    }
}
