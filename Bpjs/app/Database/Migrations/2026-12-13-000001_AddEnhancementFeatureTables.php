<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Migration;

class AddEnhancementFeatureTables extends Migration
{
    public function up()
    {
        /** @var BaseConnection $db */
        $db = $this->db;

        // 1. Tabel notifikasi (push notifikasi eksplisit per user / per role)
        if (!$db->tableExists('notifikasi')) {
            $this->forge->addField([
                'id'           => ['type' => 'INT', 'auto_increment' => true],
                'target_role'  => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'user'], // admin | petugas | user
                'target_user'  => ['type' => 'INT', 'null' => true],                               // user_id spesifik (nullable jika broadcast role)
                'target_nik'   => ['type' => 'VARCHAR', 'constraint' => 16, 'null' => true],
                'kode_cabang'  => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
                'kategori'     => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'sistem'], // kyc | iuran | kartu | rujukan | aduan | keluarga | sistem
                'judul'        => ['type' => 'VARCHAR', 'constraint' => 140],
                'pesan'        => ['type' => 'VARCHAR', 'constraint' => 255],
                'tautan'       => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
                'is_read'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'created_at'   => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->addKey(['target_role', 'created_at']);
            $this->forge->addKey(['target_nik', 'is_read']);
            $this->forge->createTable('notifikasi', true);
        }

        // 2. Tabel penanda waktu baca terakhir per akun (untuk aktivitas live & broadcast role)
        if (!$db->tableExists('notifikasi_read_state')) {
            $this->forge->addField([
                'user_id'      => ['type' => 'INT'],
                'last_read_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('user_id');
            $this->forge->createTable('notifikasi_read_state', true);
        }

        // 3. Tabel anggota_keluarga (1 KK) untuk Tahap 3
        if (!$db->tableExists('anggota_keluarga')) {
            $this->forge->addField([
                'id'               => ['type' => 'INT', 'auto_increment' => true],
                'nik_kepala'       => ['type' => 'VARCHAR', 'constraint' => 16],
                'no_kk'            => ['type' => 'VARCHAR', 'constraint' => 16],
                'nik_anggota'      => ['type' => 'VARCHAR', 'constraint' => 16],
                'nama_anggota'     => ['type' => 'VARCHAR', 'constraint' => 120],
                'hubungan'         => ['type' => 'VARCHAR', 'constraint' => 40], // Suami | Istri | Anak | Orang Tua | Lainnya
                'jenis_kelamin'    => ['type' => 'ENUM', 'constraint' => ['l', 'p'], 'default' => 'l'],
                'tgl_lahir'        => ['type' => 'DATE', 'null' => true],
                'no_kartu_bpjs'    => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
                'status_aktif'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'created_at'       => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->addUniqueKey('nik_anggota');
            $this->forge->addKey('nik_kepala');
            $this->forge->addKey('no_kk');
            $this->forge->createTable('anggota_keluarga', true);
        }

        // 4. Tabel surat_rujukan (FKTP -> FKRTL) untuk Tahap 3
        if (!$db->tableExists('surat_rujukan')) {
            $this->forge->addField([
                'id'                  => ['type' => 'INT', 'auto_increment' => true],
                'no_rujukan'          => ['type' => 'VARCHAR', 'constraint' => 40],
                'nik_peserta'         => ['type' => 'VARCHAR', 'constraint' => 16],
                'kode_cabang'         => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
                'fktp_asal'           => ['type' => 'VARCHAR', 'constraint' => 150],
                'fkrtl_tujuan'        => ['type' => 'VARCHAR', 'constraint' => 150],
                'poli_tujuan'         => ['type' => 'VARCHAR', 'constraint' => 100],
                'diagnosa_awal'       => ['type' => 'VARCHAR', 'constraint' => 200],
                'catatan_dokter'      => ['type' => 'TEXT', 'null' => true],
                'tgl_rujukan'         => ['type' => 'DATE'],
                'berlaku_sampai'      => ['type' => 'DATE'],
                'status_rujukan'      => ['type' => 'ENUM', 'constraint' => ['Aktif', 'Digunakan', 'Kedaluwarsa'], 'default' => 'Aktif'],
                'dibuat_oleh'         => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'created_at'          => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->addUniqueKey('no_rujukan');
            $this->forge->addKey('nik_peserta');
            $this->forge->createTable('surat_rujukan', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('surat_rujukan', true);
        $this->forge->dropTable('anggota_keluarga', true);
        $this->forge->dropTable('notifikasi_read_state', true);
        $this->forge->dropTable('notifikasi', true);
    }
}