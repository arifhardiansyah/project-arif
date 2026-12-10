<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Services;

class BillingSync extends BaseCommand
{
    protected $group       = 'BPJS';
    protected $name        = 'billing:sync';
    protected $description = 'Menerbitkan tagihan iuran bulan berjalan dan menonaktifkan kartu peserta menunggak lewat jatuh tempo.';

    public function run(array $params)
    {
        $result = Services::billingCycle()->syncIfNeeded(true);

        CLI::write('Sinkronisasi siklus iuran bulanan selesai:', 'green');
        CLI::write('- Periode berjalan    : ' . ($result['periode'] ?? date('Y-m')));
        CLI::write('- Tagihan baru terbit : ' . (int) ($result['generated'] ?? 0));
        CLI::write('- Peserta aktif       : ' . (int) ($result['aktif'] ?? 0));
        CLI::write('- Nonaktif menunggak  : ' . (int) ($result['nonaktif'] ?? 0), 'yellow');
    }
}