<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Merchant;
use Illuminate\Support\Str;

class MerchantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'user_id' => null,
                'code' => 'MRC001',
                'name' => 'Toko Sumber Rejeki',
                'type' => 'Retail',
                'business_type' => 'Toko',
                'business_sector' => 'Sembako',
                'province' => 'Jawa Timur',
                'city' => 'Surabaya',
                'balance' => 250000,
                'banner' => 'assets/banner.png',
                'profile_picture' => 'assets/logo.png',
            ],
            [
                'user_id' => null,
                'code' => 'MRC002',
                'name' => 'Grosir Makmur',
                'type' => 'Wholesale',
                'business_type' => 'Grosir',
                'business_sector' => 'Makanan & Minuman',
                'province' => 'Jawa Barat',
                'city' => 'Bandung',
                'balance' => 500000,
                'banner' => 'assets/banner.png',
                'profile_picture' => 'assets/logo.png',
            ],
        ];

        foreach ($data as $item) {
            Merchant::create($item);
        }
    }
}
