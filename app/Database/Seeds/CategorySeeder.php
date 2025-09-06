<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categoryModel = new \App\Models\CategoryModel();
        $categoryModel->truncate();

        $categories = [
            'Kampas Rem',
            'Oli Mesin',
            'Aki Motor',
            'Lampu Motor',
            'Ban Motor',
            'Busi',
            'Filter Udara',
            'Rantai & Gear',
            'Spion',
            'Shockbreaker'
        ];

        foreach ($categories as $name) {
            $categoryModel->insert(['name' => $name]);
        }
    }
}
