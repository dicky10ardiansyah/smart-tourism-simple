<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Database\Seeds\UnitSeeder;
use App\Database\Seeds\ProductSeeder;
use App\Database\Seeds\CategorySeeder;
use App\Database\Seeds\CustomerSeeder;
use App\Database\Seeds\SupplierSeeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        echo "Seeding: Categories...\n";
        $this->call(CategorySeeder::class);

        echo "Seeding: Units...\n";
        $this->call(UnitSeeder::class);

        echo "Seeding: Products...\n";
        $this->call(ProductSeeder::class);

        echo "Seeding: Customers...\n";
        $this->call(CustomerSeeder::class);

        echo "Seeding: Suppliers...\n";
        $this->call(SupplierSeeder::class);
    }
}
