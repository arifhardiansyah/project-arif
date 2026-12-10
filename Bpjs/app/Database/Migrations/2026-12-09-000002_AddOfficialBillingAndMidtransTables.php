<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Migration;

class AddOfficialBillingAndMidtransTables extends Migration
{
    public function up()
    {
        /** @var BaseConnection $db */
        $db = $this->db;

        // 1. Tambah tgl_bisa_bayar & gateway_order_id pada pembayaran_iuran
        if ($db->tableExists('pembayaran_iuran')) {
            if (!$db->fieldExists('tgl_bisa_bayar', 'pembayaran_iuran')) {
                $this->forge->addColumn('pembayaran_iuran', [
                    'tgl_bisa_bayar' => [
                        'type'  => 'DATE',
                        'null'  => true,
                        'after' => 'periode_bulan',
                    ],
                ]);
            }

            if (!$db->fieldExists('gateway_order_id', 'pembayaran_iuran')) {
                $this->forge->addColumn('pembayaran_iuran', [
                    'gateway_order_id' => [
                        'type'       => 'VARCHAR',
                        'constraint' => 64,
                        'null'       => true,
                        'after'      => 'metode_bayar',
                    ],
                ]);
            }

            // Isi tgl_bisa_bayar untuk data lama agar langsung konsisten
            $db->query("
                UPDATE pembayaran_iuran
                SET tgl_bisa_bayar = COALESCE(DATE(tgl_terbit), STR_TO_DATE(CONCAT(periode_bulan, '-01'), '%Y-%m-%d'))
                WHERE tgl_bisa_bayar IS NULL
            ");
        }

        // 2. Buat tabel transaksi payment gateway (Midtrans Snap + Webhook)
        if (!$db->tableExists('payment_transactions')) {
            $this->forge->addField([
                'id'                     => ['type' => 'INT', 'auto_increment' => true],
                'order_id'               => ['type' => 'VARCHAR', 'constraint' => 64],
                'nik_pendaftar'          => ['type' => 'VARCHAR', 'constraint' => 16],
                'periodes_json'          => ['type' => 'TEXT'],
                'jumlah_bulan'           => ['type' => 'INT', 'default' => 1],
                'gross_amount'           => ['type' => 'INT', 'default' => 0],
                'snap_token'             => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'payment_type'           => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
                'bank_channel'           => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
                'transaction_status'     => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'pending'],
                'gateway_transaction_id' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
                'paid_at'                => ['type' => 'DATETIME', 'null' => true],
                'raw_notification'       => ['type' => 'TEXT', 'null' => true],
                'created_at'             => ['type' => 'DATETIME', 'null' => true],
                'updated_at'             => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addPrimaryKey('id');
            $this->forge->addUniqueKey('order_id');
            $this->forge->addKey('nik_pendaftar');
            $this->forge->addKey('transaction_status');
            $this->forge->createTable('payment_transactions', true);
        }
    }

    public function down()
    {
        /** @var BaseConnection $db */
        $db = $this->db;

        $this->forge->dropTable('payment_transactions', true);

        if ($db->tableExists('pembayaran_iuran')) {
            if ($db->fieldExists('gateway_order_id', 'pembayaran_iuran')) {
                $this->forge->dropColumn('pembayaran_iuran', 'gateway_order_id');
            }
            if ($db->fieldExists('tgl_bisa_bayar', 'pembayaran_iuran')) {
                $this->forge->dropColumn('pembayaran_iuran', 'tgl_bisa_bayar');
            }
        }
    }
}