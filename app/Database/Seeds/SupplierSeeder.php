<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class SupplierSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create('id_ID');

        $supplierModel = new \App\Models\SupplierModel();

        for ($i = 1; $i <= 10; $i++) {
            $supplierModel->insert([
                'name'       => 'Supplier ' . $faker->company,
                'phone'      => $faker->phoneNumber,
                'address'    => $faker->address,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
