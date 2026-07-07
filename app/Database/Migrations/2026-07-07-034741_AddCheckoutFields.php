<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCheckoutFields extends Migration
{
    public function up()
    {
        $fields = [
            'ppn' => [
                'type' => 'DOUBLE',
                'null' => true,
            ],
            'biaya_admin' => [
                'type' => 'DOUBLE',
                'null' => true,
            ],
            'voucher_code' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
            ],
            'diskon_voucher' => [
                'type' => 'DOUBLE',
                'null' => true,
            ],
        ];

        $this->forge->addColumn('transaction', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('transaction', [
            'ppn',
            'biaya_admin',
            'voucher_code',
            'diskon_voucher'
        ]);
    }
}