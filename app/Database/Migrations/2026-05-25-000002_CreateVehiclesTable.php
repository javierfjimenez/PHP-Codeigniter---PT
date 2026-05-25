<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVehiclesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INTEGER', 'auto_increment' => true],
            'brand'       => ['type' => 'VARCHAR', 'constraint' => 80],
            'model'       => ['type' => 'VARCHAR', 'constraint' => 80],
            'year'        => ['type' => 'INTEGER'],
            'plate'       => ['type' => 'VARCHAR', 'constraint' => 20],
            'color'       => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'daily_rate'  => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'status'      => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'available'],
            'description' => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('plate');
        $this->forge->createTable('vehicles');
    }

    public function down(): void
    {
        $this->forge->dropTable('vehicles');
    }
}
