<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Migration;

class CreateOperationalJknTables extends Migration
{
    public function up()
    {
        /** @var BaseConnection $db */
        $db = $this->db;

        // 1. Tabel kelas
        if (!$db->tableExists('kelas')) {
            $this->forge->addField([
                'kelas_rawat'    => ['type' => 'VARCHAR', 'constraint' => 10],
                'iuran_perbulan' => ['type' => 'INT', 'default' => 35000],
            ]);
            $this->forge->addPrimaryKey('kelas_rawat');
            $this->forge->createTable('kelas', true);
        }

        // 2. Tabel petugas (master verifikator & petugas cetak)
        if (!$db->tableExists('petugas')) {
            $this->forge->addField([
                'id_petugas'    => ['type' => 'VARCHAR', 'constraint' => 20],
                'nama_petugas'  => ['type' => 'VARCHAR', 'constraint' => 100],
                'peran_petugas' => ['type' => 'VARCHAR', 'constraint' => 50],
            ]);
            $this->forge->addPrimaryKey('id_petugas');
            $this->forge->createTable('petugas', true);
        }

        // 3. Tabel pendaftar
        if (!$db->tableExists('pendaftar')) {
            $this->forge->addField([
                'nik_pendaftar'  => ['type' => 'VARCHAR', 'constraint' => 16],
                'no_kk'          => ['type' => 'VARCHAR', 'constraint' => 16, 'null' => true],
                'nama_pendaftar' => ['type' => 'VARCHAR', 'constraint' => 120],
                'no_kartu_bpjs'  => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
                'jenis_pekerja'  => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
                'kelas_rawat'    => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => '3'],
                'kode_cabang'    => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
                'tgl_daftar'     => ['type' => 'DATE', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('nik_pendaftar');
            $this->forge->addKey('kode_cabang');
            $this->forge->createTable('pendaftar', true);
        } elseif (!$db->fieldExists('kode_cabang', 'pendaftar')) {
            $this->forge->addColumn('pendaftar', [
                'kode_cabang' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'kelas_rawat'],
            ]);
        }

        // 4. Tabel verifikasi_pendaftaran
        if (!$db->tableExists('verifikasi_pendaftaran')) {
            $this->forge->addField([
                'id_verifikasi'          => ['type' => 'VARCHAR', 'constraint' => 20],
                'nik_pendaftar'          => ['type' => 'VARCHAR', 'constraint' => 16],
                'id_petugas_verifikator' => ['type' => 'VARCHAR', 'constraint' => 20],
                'tgl_verifikasi'         => ['type' => 'DATE', 'null' => true],
                'status_verifikasi'      => ['type' => 'ENUM', 'constraint' => ['diterima', 'ditolak']],
                'keterangan_verifikasi'  => ['type' => 'TEXT', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id_verifikasi');
            $this->forge->addKey('nik_pendaftar');
            $this->forge->createTable('verifikasi_pendaftaran', true);
        }

        // 5. Tabel pembayaran_iuran
        if (!$db->tableExists('pembayaran_iuran')) {
            $this->forge->addField([
                'id_pembayaran'         => ['type' => 'VARCHAR', 'constraint' => 20],
                'nik_pendaftar'         => ['type' => 'VARCHAR', 'constraint' => 16],
                'kode_iuran'            => ['type' => 'VARCHAR', 'constraint' => 40],
                'paket_program'         => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
                'nominal_iuran'         => ['type' => 'INT', 'default' => 35000],
                'status_pembayaran'     => ['type' => 'ENUM', 'constraint' => ['belum bayar', 'menunggu konfirmasi', 'lunas'], 'default' => 'belum bayar'],
                'metode_bayar'          => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
                'tgl_terbit'            => ['type' => 'DATETIME', 'null' => true],
                'tgl_bayar'             => ['type' => 'DATETIME', 'null' => true],
                'tgl_konfirmasi'        => ['type' => 'DATETIME', 'null' => true],
                'id_petugas_konfirmasi' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id_pembayaran');
            $this->forge->addUniqueKey('kode_iuran');
            $this->forge->addKey('nik_pendaftar');
            $this->forge->createTable('pembayaran_iuran', true);
        }

        // 6. Tabel pencetakan_kartu
        if (!$db->tableExists('pencetakan_kartu')) {
            $this->forge->addField([
                'id_cetak'            => ['type' => 'VARCHAR', 'constraint' => 20],
                'nik_pendaftar'       => ['type' => 'VARCHAR', 'constraint' => 16],
                'id_petugas_pencetak' => ['type' => 'VARCHAR', 'constraint' => 20],
                'tgl_cetak'           => ['type' => 'DATE', 'null' => true],
                'status_cetak'        => ['type' => 'ENUM', 'constraint' => ['dicetak', 'dikirim via kurir', 'diterima peserta'], 'default' => 'dicetak'],
            ]);
            $this->forge->addPrimaryKey('id_cetak');
            $this->forge->addKey('nik_pendaftar');
            $this->forge->createTable('pencetakan_kartu', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('pencetakan_kartu', true);
        $this->forge->dropTable('pembayaran_iuran', true);
        $this->forge->dropTable('verifikasi_pendaftaran', true);
        $this->forge->dropTable('pendaftar', true);
        $this->forge->dropTable('petugas', true);
        $this->forge->dropTable('kelas', true);
    }
}