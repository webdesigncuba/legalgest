<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFieldContractTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('contracts', [
            'mount' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'null' => false,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('contracts', 'client_id');
    }
}
