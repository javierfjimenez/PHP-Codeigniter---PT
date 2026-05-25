<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRentalsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                 => ['type' => 'INTEGER', 'auto_increment' => true],
            'user_id'            => ['type' => 'INTEGER'],
            'vehicle_id'         => ['type' => 'INTEGER'],
            'start_date'         => ['type' => 'DATE'],
            'end_date'           => ['type' => 'DATE'],
            'actual_return_date' => ['type' => 'DATE', 'null' => true],
            'status'             => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'active'],
            'total_cost'         => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'notes'              => ['type' => 'TEXT', 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addKey('vehicle_id');
        $this->forge->createTable('rentals');
    }

    public function down(): void
    {
        $this->forge->dropTable('rentals');
    }
}
