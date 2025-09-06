<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create('id_ID');

        $categoryModel = new \App\Models\CategoryModel();
        $unitModel     = new \App\Models\UnitModel();
        $productModel  = new \App\Models\ProductModel();

        $productModel->truncate();

        // Ambil ID
        $categoryIDs = array_column($categoryModel->select('id')->findAll(), 'id');
        $unitIDs     = array_column($unitModel->select('id')->findAll(), 'id');

        // Contoh nama sparepart
        $productNames = [
            'Kampas Rem Belakang Honda Beat',
            'Oli Mesin Yamalube 1L',
            'Aki Kering GS Astra',
            'Lampu LED Motor 12V',
            'Ban Tubeless FDR 90/80-14',
            'Busi NGK Iridium',
            'Filter Udara Mio M3',
            'Rantai & Gear Set Supra X 125',
            'Spion Retro Universal',
            'Shockbreaker Belakang Yamaha NMAX',
            'Kampas Kopling Vario 125',
            'Oli Gardan Federal',
            'Lampu Sein Smoke LED',
            'Ban Belakang IRC 100/80-14',
            'Busi Denso U22',
            'Filter Udara Scoopy',
            'Gear Set Vega R',
            'Spion Lipat Ninja Look',
            'Shock Depan Vixion',
            'Kampas Rem Depan Supra Fit'
        ];

        foreach ($productNames as $name) {
            $costPrice = $faker->numberBetween(10000, 150000);
            $wholesalePrice = $costPrice + $faker->numberBetween(5000, 20000);
            $retailPrice = $wholesalePrice + $faker->numberBetween(5000, 15000);
            $servicePrice = $retailPrice + $faker->numberBetween(5000, 10000);

            $productModel->insert([
                'name'            => $name,
                'category_id'     => $faker->randomElement($categoryIDs),
                'unit_id'         => $faker->randomElement($unitIDs),
                'stock'           => $faker->numberBetween(5, 100),
                'cost_price'      => $costPrice,
                'wholesale_price' => $wholesalePrice,
                'retail_price'    => $retailPrice,
                'service_price'   => $servicePrice,
            ]);
        }
    }
}
