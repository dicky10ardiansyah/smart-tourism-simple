<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run()
    {
        $unitModel = new \App\Models\UnitModel();
        $unitModel->truncate();

        $units = [
            'Pcs',
            'Liter',
            'Set',
            'Botol',
            'Pasang',
            'Kaleng',
            'Bungkus',
        ];

        foreach ($units as $name) {
            $unitModel->insert(['name' => $name]);
        }
    }
}
