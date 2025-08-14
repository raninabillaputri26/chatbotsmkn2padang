<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFactoriesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField('id');
        $this->forge->addField([
            'name'       => ['type' => 'VARCHAR', 'constraint' => 31],
            'uid'        => ['type' => 'VARCHAR', 'constraint' => 31],
            'class'      => ['type' => 'VARCHAR', 'constraint' => 63],
            'icon'       => ['type' => 'VARCHAR', 'constraint' => 31],
            'summary'    => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('name');
        $this->forge->addKey('uid');
        $this->forge->addKey(['deleted_at', 'id']);
        $this->forge->addKey('created_at');

        $this->forge->createTable('factories');
    }

    public function down(): void
    {
        $this->forge->dropTable('factories');
    }
}
