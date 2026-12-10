<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\Migration;

class AddMonthlyBillingCycleColumns extends Migration
{
    public function up()
    {
        /** @var BaseConnection $db */
        $db = $this->db;

        // 1. Tambah periode_bulan & jatuh_tempo pada pembayaran_iuran
        if ($db->tableExists('pembayaran_iuran')) {
            if (!$db->fieldExists('periode_bulan', 'pembayaran_iuran')) {
                $this->forge->addColumn('pembayaran_iuran', [
                    'periode_bulan' => [
                        'type'       => 'CHAR',
                        'constraint' => 7,
                        'null'       => true,
                        'after'      => 'kode_iuran',
                    ],
                ]);
            }

            if (!$db->fieldExists('jatuh_tempo', 'pembayaran_iuran')) {
                $this->forge->addColumn('pembayaran_iuran', [
                    'jatuh_tempo' => [
                        'type'  => 'DATE',
                        'null'  => true,
                        'after' => 'periode_bulan',
                    ],
                ]);
            }

            // Isi data lama yang belum memiliki periode_bulan & jatuh_tempo
            $db->query("
                UPDATE pembayaran_iuran
                SET periode_bulan = DATE_FORMAT(COALESCE(tgl_terbit, NOW()), '%Y-%m')
                WHERE periode_bulan IS NULL OR periode_bulan = ''
            ");
            $db->query("
                UPDATE pembayaran_iuran
                SET jatuh_tempo = STR_TO_DATE(CONCAT(periode_bulan, '-10'), '%Y-%m-%d')
                WHERE jatuh_tempo IS NULL AND periode_bulan IS NOT NULL AND periode_bulan != ''
            ");

            // Tambah indeks komposit untuk pencarian per peserta & periode
            $idxExists = $db->query("SHOW INDEX FROM pembayaran_iuran WHERE Key_name = 'idx_iuran_nik_periode'")->getResultArray();
            if (empty($idxExists)) {
                $db->query('CREATE INDEX idx_iuran_nik_periode ON pembayaran_iuran (nik_pendaftar, periode_bulan)');
            }
        }

        // 2. Tambah status_kepesertaan pada users
        if ($db->tableExists('users') && !$db->fieldExists('status_kepesertaan', 'users')) {
            $this->forge->addColumn('users', [
                'status_kepesertaan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 25,
                    'default'    => 'BELUM_DAFTAR',
                    'after'      => 'is_jkn_registered',
                ],
            ]);

            // Sinkronkan status awal akun peserta yang sudah ada
            $db->query("
                UPDATE users
                SET status_kepesertaan = CASE
                    WHEN is_jkn_registered = 1 THEN 'AKTIF'
                    ELSE 'BELUM_DAFTAR'
                END
                WHERE LOWER(role) = 'user'
            ");

            if ($db->tableExists('pendaftar')) {
                $nikCol = $db->fieldExists('nik_pendaftar', 'pendaftar') ? 'nik_pendaftar' : 'nik';
                $db->query("
                    UPDATE users u
                    INNER JOIN pendaftar p ON p.{$nikCol} = u.nik
                    SET u.status_kepesertaan = 'MENUNGGU_AKTIVASI'
                    WHERE LOWER(u.role) = 'user' AND u.is_jkn_registered = 0
                ");
            }
        }
    }

    public function down()
    {
        /** @var BaseConnection $db */
        $db = $this->db;

        if ($db->tableExists('pembayaran_iuran')) {
            if ($db->fieldExists('jatuh_tempo', 'pembayaran_iuran')) {
                $this->forge->dropColumn('pembayaran_iuran', 'jatuh_tempo');
            }
            if ($db->fieldExists('periode_bulan', 'pembayaran_iuran')) {
                $this->forge->dropColumn('pembayaran_iuran', 'periode_bulan');
            }
        }

        if ($db->tableExists('users') && $db->fieldExists('status_kepesertaan', 'users')) {
            $this->forge->dropColumn('users', 'status_kepesertaan');
        }
    }
}