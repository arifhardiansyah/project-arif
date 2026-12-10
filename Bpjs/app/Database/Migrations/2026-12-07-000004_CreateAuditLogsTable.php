<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Migration;

class CreateAuditLogsTable extends Migration
{
    public function up()
    {
        /** @var BaseConnection $db */
        $db = $this->db;

        if (!$db->tableExists('audit_logs')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'auto_increment' => true],
                'user_id'    => ['type' => 'INT', 'default' => 0],
                'actor_name' => ['type' => 'VARCHAR', 'constraint' => 120],
                'actor_role' => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'admin'],
                'action'     => ['type' => 'VARCHAR', 'constraint' => 60],
                'entity'     => ['type' => 'VARCHAR', 'constraint' => 60],
                'entity_id'  => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
                'detail'     => ['type' => 'VARCHAR', 'constraint' => 255],
                'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->addKey('user_id');
            $this->forge->addKey('action');
            $this->forge->addKey('created_at');
            $this->forge->createTable('audit_logs', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('audit_logs', true);
    }
}