<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTblTds extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'constraint'     => 20,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nilai_tds' => [
                'type'       => 'FLOAT',
                'null'       => false,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('tbl_tds');
    }

    public function down()
    {
        $this->forge->dropTable('tbl_tds', true);
    }
}
