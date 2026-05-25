<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = [
            [
                'brand'       => 'Toyota',
                'model'       => 'Corolla',
                'year'        => 2022,
                'plate'       => 'ABC-1234',
                'color'       => 'Blanco',
                'daily_rate'  => 45.00,
                'status'      => 'available',
                'description' => null,
            ],
            [
                'brand'       => 'Honda',
                'model'       => 'Civic',
                'year'        => 2023,
                'plate'       => 'DEF-5678',
                'color'       => 'Negro',
                'daily_rate'  => 50.00,
                'status'      => 'available',
                'description' => null,
            ],
            [
                'brand'       => 'Ford',
                'model'       => 'Explorer',
                'year'        => 2021,
                'plate'       => 'GHI-9012',
                'color'       => 'Gris',
                'daily_rate'  => 75.00,
                'status'      => 'available',
                'description' => null,
            ],
            [
                'brand'       => 'Chevrolet',
                'model'       => 'Spark',
                'year'        => 2022,
                'plate'       => 'JKL-3456',
                'color'       => 'Rojo',
                'daily_rate'  => 35.00,
                'status'      => 'maintenance',
                'description' => 'Revisión de frenos programada.',
            ],
            [
                'brand'       => 'Hyundai',
                'model'       => 'Tucson',
                'year'        => 2023,
                'plate'       => 'MNO-7890',
                'color'       => 'Azul',
                'daily_rate'  => 65.00,
                'status'      => 'available',
                'description' => null,
            ],
        ];

        $this->db->table('vehicles')->insertBatch($vehicles);
    }
}
