<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Migration;

class CreatePublicPortalAndServiceTables extends Migration
{
    public function up()
    {
        /** @var BaseConnection $db */
        $db = $this->db;

        // 1. Tabel faskes
        if (!$db->tableExists('faskes')) {
            $this->forge->addField([
                'id'           => ['type' => 'INT', 'auto_increment' => true],
                'kode_faskes'  => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
                'nama_faskes'  => ['type' => 'VARCHAR', 'constraint' => 150],
                'jenis'        => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
                'jenis_faskes' => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
                'telepon'      => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
                'alamat'       => ['type' => 'TEXT', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable('faskes', true);
        }

        // 2. Tabel berita
        if (!$db->tableExists('berita')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'auto_increment' => true],
                'judul'      => ['type' => 'VARCHAR', 'constraint' => 200],
                'kategori'   => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'Berita Terkini'],
                'gambar'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'konten'     => ['type' => 'LONGTEXT'],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable('berita', true);
        }

        // 3. Tabel pengaduan
        if (!$db->tableExists('pengaduan')) {
            $this->forge->addField([
                'id'              => ['type' => 'INT', 'auto_increment' => true],
                'nik'             => ['type' => 'VARCHAR', 'constraint' => 16, 'null' => true],
                'nama_pelapor'    => ['type' => 'VARCHAR', 'constraint' => 120],
                'kategori'        => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Umum'],
                'isi_pengaduan'   => ['type' => 'TEXT'],
                'status'          => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'Menunggu'],
                'tanggapan_admin' => ['type' => 'TEXT', 'null' => true],
                'created_at'      => ['type' => 'DATETIME', 'null' => true],
                'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable('pengaduan', true);
        }

        // 4. Tabel regulasi
        if (!$db->tableExists('regulasi')) {
            $this->forge->addField([
                'id'             => ['type' => 'INT', 'auto_increment' => true],
                'nomor_regulasi' => ['type' => 'VARCHAR', 'constraint' => 100],
                'kategori'       => ['type' => 'VARCHAR', 'constraint' => 80],
                'judul'          => ['type' => 'VARCHAR', 'constraint' => 200],
                'ringkasan'      => ['type' => 'TEXT'],
                'created_at'     => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable('regulasi', true);
        }

        // 5. Tabel faq
        if (!$db->tableExists('faq')) {
            $this->forge->addField([
                'id'         => ['type' => 'INT', 'auto_increment' => true],
                'kategori'   => ['type' => 'VARCHAR', 'constraint' => 80],
                'pertanyaan' => ['type' => 'VARCHAR', 'constraint' => 255],
                'jawaban'    => ['type' => 'TEXT'],
                'urutan'     => ['type' => 'INT', 'default' => 1],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->createTable('faq', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('faq', true);
        $this->forge->dropTable('regulasi', true);
        $this->forge->dropTable('pengaduan', true);
        $this->forge->dropTable('berita', true);
        $this->forge->dropTable('faskes', true);
    }
}