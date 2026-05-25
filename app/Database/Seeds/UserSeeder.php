<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Admin Principal',
                'email'    => 'admin@rentcar.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'     => 'admin',
            ],
            [
                'name'     => 'Carlos Méndez',
                'email'    => 'carlos@example.com',
                'password' => password_hash('client123', PASSWORD_DEFAULT),
                'role'     => 'client',
            ],
            [
                'name'     => 'Laura Pérez',
                'email'    => 'laura@example.com',
                'password' => password_hash('client123', PASSWORD_DEFAULT),
                'role'     => 'client',
            ],
        ];

        $this->db->table('users')->insertBatch($users);
    }
}
