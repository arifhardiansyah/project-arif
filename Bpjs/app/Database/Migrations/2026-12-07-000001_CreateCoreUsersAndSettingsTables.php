<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Migration;

class CreateCoreUsersAndSettingsTables extends Migration
{
    public function up()
    {
        /** @var BaseConnection $db */
        $db = $this->db;

        // 1. Tabel kantor_cabang
        if (!$db->tableExists('kantor_cabang')) {
            $this->forge->addField([
                'kode_cabang'      => ['type' => 'VARCHAR', 'constraint' => 20],
                'nama_cabang'      => ['type' => 'VARCHAR', 'constraint' => 120],
                'kanwil'           => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'provinsi_cakupan' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'alamat'           => ['type' => 'TEXT', 'null' => true],
                'telepon'          => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            ]);
            $this->forge->addPrimaryKey('kode_cabang');
            $this->forge->createTable('kantor_cabang', true);
        }

        // 2. Tabel users
        if (!$db->tableExists('users')) {
            $this->forge->addField([
                'id'                => ['type' => 'INT', 'auto_increment' => true],
                'nik'               => ['type' => 'VARCHAR', 'constraint' => 16],
                'nama_lengkap'      => ['type' => 'VARCHAR', 'constraint' => 120],
                'email'             => ['type' => 'VARCHAR', 'constraint' => 120],
                'password'          => ['type' => 'VARCHAR', 'constraint' => 255],
                'foto_profil'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'role'              => ['type' => 'ENUM', 'constraint' => ['admin', 'petugas', 'user'], 'default' => 'user'],
                'kode_cabang'       => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
                'is_jkn_registered' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'is_active'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'is_verified'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'email_verified_at' => ['type' => 'DATETIME', 'null' => true],
                'can_create'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'can_read'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'can_update'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'can_delete'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'created_at'        => ['type' => 'DATETIME', 'null' => true],
                'updated_at'        => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->addUniqueKey('nik');
            $this->forge->addUniqueKey('email');
            $this->forge->createTable('users', true);
        } else {
            if (!$db->fieldExists('foto_profil', 'users')) {
                $this->forge->addColumn('users', [
                    'foto_profil' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'password'],
                ]);
            }
            if (!$db->fieldExists('kode_cabang', 'users')) {
                $this->forge->addColumn('users', [
                    'kode_cabang' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'role'],
                ]);
            }
        }

        // 3. Tabel site_settings
        if (!$db->tableExists('site_settings')) {
            $this->forge->addField([
                'id'            => ['type' => 'INT', 'auto_increment' => true],
                'setting_key'   => ['type' => 'VARCHAR', 'constraint' => 100],
                'setting_value' => ['type' => 'TEXT', 'null' => true],
                'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->addUniqueKey('setting_key');
            $this->forge->createTable('site_settings', true);
        }

        // 4. Tabel log_aktivitas_petugas
        if (!$db->tableExists('log_aktivitas_petugas')) {
            $this->forge->addField([
                'id'            => ['type' => 'INT', 'auto_increment' => true],
                'user_id'       => ['type' => 'INT'],
                'nik_petugas'   => ['type' => 'VARCHAR', 'constraint' => 16],
                'nama_petugas'  => ['type' => 'VARCHAR', 'constraint' => 100],
                'email_petugas' => ['type' => 'VARCHAR', 'constraint' => 100],
                'kode_cabang'   => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
                'aktivitas'     => ['type' => 'VARCHAR', 'constraint' => 60],
                'target_nik'    => ['type' => 'VARCHAR', 'constraint' => 16, 'null' => true],
                'detail'        => ['type' => 'VARCHAR', 'constraint' => 255],
                'ip_address'    => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
                'created_at'    => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->addKey('user_id');
            $this->forge->addKey('created_at');
            $this->forge->createTable('log_aktivitas_petugas', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('log_aktivitas_petugas', true);
        $this->forge->dropTable('site_settings', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('kantor_cabang', true);
    }
}