<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentTable extends Migration
{
   public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'auto_increment' => true],
            'client_id'   => ['type' => 'INT', 'unsigned' => true],
            'contract_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'amount'      => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'method'      => ['type' => 'VARCHAR', 'constraint' => 50], // ex: boleto, pix, cartão
            'status'      => ['type' => 'ENUM', 'constraint' => ['pending', 'paid', 'cancelled','completed'], 'default' => 'pending'],
            'paid_at'     => ['type' => 'DATETIME', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('client_id', 'clients', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('contract_id', 'contracts', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('payments');
    }

    public function down()
    {
        $this->forge->dropTable('payments');
    }
}
