<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Services;

class BillingSync extends BaseCommand
{
    protected $group       = 'BPJS';
    protected $name        = 'billing:sync';
    protected $description = 'Menerbitkan tagihan bulanan, evaluasi tunggakan, dan mengirim email pengingat jatuh tempo tgl 10.';
    protected $options     = [
        '--remind' => 'Paksa kirim email pengingat iuran sekarang (untuk pengujian di luar tanggal 1-10).',
    ];

    public function run(array $params)
    {
        $result = Services::billingCycle()->syncIfNeeded(true);

        CLI::write('Sinkronisasi siklus iuran bulanan selesai:', 'green');
        CLI::write('- Periode berjalan    : ' . ($result['periode'] ?? date('Y-m')));
        CLI::write('- Tagihan baru terbit : ' . (int) ($result['generated'] ?? 0));
        CLI::write('- Peserta aktif       : ' . (int) ($result['aktif'] ?? 0));
        CLI::write('- Nonaktif menunggak  : ' . (int) ($result['nonaktif'] ?? 0), 'yellow');

        $forceRemind = array_key_exists('remind', $params) || CLI::getOption('remind') !== null;
        $remindRes   = Services::notification()->sendDueReminders($forceRemind);

        CLI::newLine();
        CLI::write('Pengingat Email Jatuh Tempo Iuran:', 'cyan');
        CLI::write('- Email terkirim      : ' . (int) ($remindRes['sent'] ?? 0), 'green');
        CLI::write('- Dilewati            : ' . (int) ($remindRes['skipped'] ?? 0));
        CLI::write('- Keterangan          : ' . (string) ($remindRes['reason'] ?? '-'));
    }
}