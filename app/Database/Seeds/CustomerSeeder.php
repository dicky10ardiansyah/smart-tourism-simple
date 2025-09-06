<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class CustomerSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create('id_ID'); // pakai lokal Indonesia

        $customerModel = new \App\Models\CustomerModel();

        for ($i = 1; $i <= 10; $i++) {
            $customerModel->insert([
                'name'       => $faker->name,
                'phone'      => $faker->phoneNumber,
                'address'    => $faker->address,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
