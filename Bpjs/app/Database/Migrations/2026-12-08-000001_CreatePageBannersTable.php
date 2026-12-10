<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Migration;

class CreatePageBannersTable extends Migration
{
    public function up()
    {
        /** @var BaseConnection $db */
        $db = $this->db;

        if (!$db->tableExists('page_banners')) {
            $this->forge->addField([
                'id'            => ['type' => 'INT', 'auto_increment' => true],
                'section_key'   => ['type' => 'VARCHAR', 'constraint' => 80],
                'section_label' => ['type' => 'VARCHAR', 'constraint' => 140],
                'page_group'    => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'Umum'],
                'image_file'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'alt_text'      => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
                'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'created_at'    => ['type' => 'DATETIME', 'null' => true],
                'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->addUniqueKey('section_key');
            $this->forge->addKey('page_group');
            $this->forge->createTable('page_banners', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('page_banners', true);
    }
}