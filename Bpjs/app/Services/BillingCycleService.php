<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Config\Services;

class BillingCycleService
{
    public function __construct(
        protected ?BaseConnection $db = null
    ) {
    }

    protected function db(): BaseConnection
    {
        if ($this->db === null) {
            $this->db = Database::connect();
        }

        return $this->db;
    }

    public function isSchemaReady(): bool
    {
        $db = $this->db();
        return $db->tableExists('pembayaran_iuran')
            && $db->fieldExists('periode_bulan', 'pembayaran_iuran')
            && $db->fieldExists('jatuh_tempo', 'pembayaran_iuran');
    }

    public function syncIfNeeded(bool $force = false): array
    {
        if (!$this->isSchemaReady()) {
            return ['ran' => false, 'generated' => 0, 'nonaktif' => 0, 'aktif' => 0];
        }

        $today = date('Y-m-d');
        if (!$force && $this->getLastSyncDate() === $today) {
            return ['ran' => false, 'generated' => 0, 'nonaktif' => 0, 'aktif' => 0];
        }

        $gen  = $this->generateMonthlyBills(date('Y-m'));
        $eval = $this->evaluateDelinquency($today);
        $this->saveLastSyncDate($today);

        return [
            'ran'       => true,
            'periode'   => $gen['periode'],
            'generated' => $gen['generated'],
            'nonaktif'  => $eval['nonaktif'],
            'aktif'     => $eval['aktif'],
        ];
    }

    public function createInitialBill(string $nik, ?string $tglVerifikasi = null): ?array
    {
        $db = $this->db();
        if (!$db->tableExists('pembayaran_iuran')) {
            return null;
        }

        $existing = $db->table('pembayaran_iuran')
            ->where('nik_pendaftar', $nik)
            ->get()
            ->getRowArray();

        if ($existing) {
            return $existing;
        }

        $pendaftar = $db->table('pendaftar p')
            ->select('p.kelas_rawat, k.iuran_perbulan')
            ->join('kelas k', 'k.kelas_rawat = p.kelas_rawat', 'left')
            ->where('p.nik_pendaftar', $nik)
            ->get()
            ->getRowArray();

        $baseDate     = ($tglVerifikasi && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglVerifikasi))
            ? $tglVerifikasi
            : date('Y-m-d');
        $tglBisaBayar = date('Y-m-d', strtotime($baseDate . ' +14 days'));
        $jatuhTempo   = date('Y-m-d', strtotime($baseDate . ' +30 days'));
        $periode      = date('Y-m', strtotime($tglBisaBayar));
        $nominal      = (int) ($pendaftar['iuran_perbulan'] ?? 35000);
        $kelasName    = strtoupper((string) ($pendaftar['kelas_rawat'] ?? '3'));
        $kodeIuran    = 'VA-JKN-' . str_replace('-', '', $periode) . '-' . strtoupper(bin2hex(random_bytes(3)));

        $row = [
            'id_pembayaran'     => 'by' . bin2hex(random_bytes(5)),
            'nik_pendaftar'     => $nik,
            'kode_iuran'        => $kodeIuran,
            'paket_program'     => 'JKN-KIS (Kelas ' . $kelasName . ') • Iuran Pertama',
            'nominal_iuran'     => $nominal > 0 ? $nominal : 35000,
            'status_pembayaran' => 'belum bayar',
            'tgl_terbit'        => date('Y-m-d H:i:s'),
        ];

        if ($db->fieldExists('periode_bulan', 'pembayaran_iuran')) {
            $row['periode_bulan'] = $periode;
        }
        if ($db->fieldExists('tgl_bisa_bayar', 'pembayaran_iuran')) {
            $row['tgl_bisa_bayar'] = $tglBisaBayar;
        }
        if ($db->fieldExists('jatuh_tempo', 'pembayaran_iuran')) {
            $row['jatuh_tempo'] = $jatuhTempo;
        }

        $db->table('pembayaran_iuran')->insert($row);
        return $row;
    }

    public function generateMonthlyBills(?string $targetPeriode = null): array
    {
        $periode = ($targetPeriode && preg_match('/^\d{4}-\d{2}$/', $targetPeriode))
            ? $targetPeriode
            : date('Y-m');

        if (!$this->isSchemaReady()) {
            return ['periode' => $periode, 'generated' => 0];
        }

        $db             = $this->db();
        $hasEligibleCol = $db->fieldExists('tgl_bisa_bayar', 'pembayaran_iuran');
        $dueDate        = $periode . '-10';
        $eligibleDate   = $periode . '-01';

        $activeNiksRows = $db->table('pembayaran_iuran')
            ->select('nik_pendaftar')
            ->distinct()
            ->where('status_pembayaran', 'lunas')
            ->get()
            ->getResultArray();

        $generated = 0;

        foreach ($activeNiksRows as $row) {
            $nik = trim((string) ($row['nik_pendaftar'] ?? ''));
            if ($nik === '') {
                continue;
            }

            $exists = $db->table('pembayaran_iuran')
                ->where('nik_pendaftar', $nik)
                ->where('periode_bulan', $periode)
                ->countAllResults() > 0;

            if ($exists) {
                continue;
            }

            $pendaftar = $db->table('pendaftar p')
                ->select('p.kelas_rawat, k.iuran_perbulan')
                ->join('kelas k', 'k.kelas_rawat = p.kelas_rawat', 'left')
                ->where('p.nik_pendaftar', $nik)
                ->get()
                ->getRowArray();

            if (!$pendaftar) {
                continue;
            }

            $kelas     = strtoupper(trim((string) ($pendaftar['kelas_rawat'] ?? '3')));
            $nominal   = (int) ($pendaftar['iuran_perbulan'] ?? 35000);
            $ymCompact = str_replace('-', '', $periode);

            $insert = [
                'id_pembayaran'     => 'by' . bin2hex(random_bytes(5)),
                'nik_pendaftar'     => $nik,
                'kode_iuran'        => 'VA-JKN-' . $ymCompact . '-' . strtoupper(bin2hex(random_bytes(3))),
                'periode_bulan'     => $periode,
                'jatuh_tempo'       => $dueDate,
                'paket_program'     => 'JKN-KIS (Kelas ' . $kelas . ') • ' . $this->formatPeriodeLabel($periode),
                'nominal_iuran'     => $nominal > 0 ? $nominal : 35000,
                'status_pembayaran' => 'belum bayar',
                'tgl_terbit'        => date('Y-m-d H:i:s'),
            ];

            if ($hasEligibleCol) {
                $insert['tgl_bisa_bayar'] = $eligibleDate;
            }

            $db->table('pembayaran_iuran')->insert($insert);
            $generated++;
        }

        return [
            'periode'   => $periode,
            'due_date'  => $dueDate,
            'generated' => $generated,
        ];
    }

    public function evaluateDelinquency(?string $referenceDate = null): array
    {
        if (!$this->isSchemaReady()) {
            return ['nonaktif' => 0, 'aktif' => 0];
        }

        $refDate = ($referenceDate && preg_match('/^\d{4}-\d{2}-\d{2}$/', $referenceDate))
            ? $referenceDate
            : date('Y-m-d');

        $db      = $this->db();
        $nikRows = $db->table('pembayaran_iuran')
            ->select('nik_pendaftar')
            ->distinct()
            ->get()
            ->getResultArray();

        $cntNonaktif = 0;
        $cntAktif    = 0;

        foreach ($nikRows as $r) {
            $nik = trim((string) ($r['nik_pendaftar'] ?? ''));
            if ($nik === '') {
                continue;
            }
            $st = $this->syncParticipantStatus($nik, $refDate);
            if ($st === 'NONAKTIF_MENUNGGAK') {
                $cntNonaktif++;
            } elseif ($st === 'AKTIF') {
                $cntAktif++;
            }
        }

        return [
            'nonaktif' => $cntNonaktif,
            'aktif'    => $cntAktif,
        ];
    }

    public function syncParticipantStatus(string $nik, ?string $referenceDate = null): string
    {
        $nik = trim($nik);
        if ($nik === '') {
            return 'BELUM_DAFTAR';
        }

        $db           = $this->db();
        $refDate      = ($referenceDate && preg_match('/^\d{4}-\d{2}-\d{2}$/', $referenceDate))
            ? $referenceDate
            : date('Y-m-d');
        $currentMonth = substr($refDate, 0, 7);

        $prevStatus = '';
        if ($db->tableExists('users') && $db->fieldExists('status_kepesertaan', 'users')) {
            $prevRow    = $db->table('users')->select('status_kepesertaan')->where('nik', $nik)->get()->getRowArray();
            $prevStatus = strtoupper(trim((string) ($prevRow['status_kepesertaan'] ?? '')));
        }

        $hasEverLunas = $db->tableExists('pembayaran_iuran')
            ? $db->table('pembayaran_iuran')
                ->where('nik_pendaftar', $nik)
                ->where('status_pembayaran', 'lunas')
                ->countAllResults() > 0
            : false;

        $overdueBills = [];

        if (!$hasEverLunas) {
            $inPendaftar = $db->tableExists('pendaftar')
                ? $db->table('pendaftar')->where('nik_pendaftar', $nik)->countAllResults() > 0
                : false;

            $status = $inPendaftar ? 'MENUNGGU_AKTIVASI' : 'BELUM_DAFTAR';
            $isReg  = 0;
        } else {
            if ($this->isSchemaReady()) {
                $overdueBills = $db->table('pembayaran_iuran')
                    ->select('nominal_iuran')
                    ->where('nik_pendaftar', $nik)
                    ->where('status_pembayaran !=', 'lunas')
                    ->where('periode_bulan IS NOT NULL', null, false)
                    ->where('periode_bulan <', $currentMonth)
                    ->get()
                    ->getResultArray();
            }

            if (count($overdueBills) > 0) {
                $status = 'NONAKTIF_MENUNGGAK';
                $isReg  = 0;
            } else {
                $status = 'AKTIF';
                $isReg  = 1;
            }
        }

        if ($db->tableExists('users')) {
            $upd = ['is_jkn_registered' => $isReg];
            if ($db->fieldExists('status_kepesertaan', 'users')) {
                $upd['status_kepesertaan'] = $status;
            }
            $db->table('users')->where('nik', $nik)->update($upd);
        }

        // Kirim email peringatan nonaktif saat baru berpindah ke NONAKTIF_MENUNGGAK
        if ($status === 'NONAKTIF_MENUNGGAK' && $prevStatus !== 'NONAKTIF_MENUNGGAK') {
            $jumlahTunggakan = count($overdueBills);
            $totalTunggakan  = array_sum(array_map(static fn (array $r): int => (int) ($r['nominal_iuran'] ?? 0), $overdueBills));
            try {
                Services::notification()->notifyMembershipSuspended($nik, $jumlahTunggakan, $totalTunggakan);
            } catch (\Throwable $e) {
                log_message('warning', 'Gagal kirim email penonaktifan kartu KIS: ' . $e->getMessage());
            }
        }

        return $status;
    }

    public function getParticipantBillingSummary(string $nik): array
    {
        $db           = $this->db();
        $today        = date('Y-m-d');
        $currentMonth = date('Y-m');

        if ($nik === '' || !$db->tableExists('pembayaran_iuran')) {
            return [
                'has_ever_lunas'      => false,
                'is_aktif'            => false,
                'is_menunggak'        => false,
                'is_masa_tunggu'      => false,
                'tgl_bisa_bayar'      => null,
                'sisa_hari_tunggu'    => 0,
                'is_lewat_tgl10'      => false,
                'status_kepesertaan'  => 'BELUM_DAFTAR',
                'jumlah_tunggakan'    => 0,
                'total_tunggakan'     => 0,
                'total_belum_bayar'   => 0,
                'bulan_terbayar_muka' => 0,
                'lunas_sampai_label'  => null,
                'tagihan_prioritas'   => null,
                'tagihan_belum_lunas' => [],
                'riwayat_tagihan'     => [],
            ];
        }

        $builder = $db->table('pembayaran_iuran')->where('nik_pendaftar', $nik);
        if ($this->isSchemaReady()) {
            $builder->orderBy('periode_bulan', 'DESC');
        }
        $bills = $builder->orderBy('tgl_terbit', 'DESC')->get()->getResultArray();

        $hasEverLunas       = false;
        $suspendedBills     = [];
        $gracePastDueBills  = [];
        $unpaidBills        = [];
        $totalTunggakan     = 0;
        $totalBelumBayar    = 0;
        $advancePaidCount   = 0;
        $maxPaidPeriode     = '';

        foreach ($bills as &$b) {
            $st      = (string) ($b['status_pembayaran'] ?? 'belum bayar');
            $periode = (string) ($b['periode_bulan'] ?? '');
            $jt      = (string) ($b['jatuh_tempo'] ?? '');
            $tBisa   = (string) ($b['tgl_bisa_bayar'] ?? '');

            $isSuspendedOverdue = ($st !== 'lunas' && $periode !== '' && $periode < $currentMonth);
            $isPastDueGrace     = ($st !== 'lunas' && $periode === $currentMonth && $jt !== '' && $jt < $today);
            $isWaiting14        = ($st !== 'lunas' && $tBisa !== '' && $tBisa > $today);

            $b['is_overdue']        = $isSuspendedOverdue;
            $b['is_past_due_grace'] = $isPastDueGrace;
            $b['is_waiting_14']     = $isWaiting14;
            $b['periode_label']     = $periode !== ''
                ? $this->formatPeriodeLabel($periode)
                : (!empty($b['tgl_terbit']) ? date('M Y', strtotime((string) $b['tgl_terbit'])) : 'Bulan Berjalan');

            if ($st === 'lunas') {
                $hasEverLunas = true;
                if ($periode > $maxPaidPeriode) {
                    $maxPaidPeriode = $periode;
                }
                if ($periode > $currentMonth) {
                    $advancePaidCount++;
                }
            } else {
                $unpaidBills[]    = $b;
                $totalBelumBayar += (int) ($b['nominal_iuran'] ?? 0);
                if ($isSuspendedOverdue) {
                    $suspendedBills[] = $b;
                    $totalTunggakan  += (int) ($b['nominal_iuran'] ?? 0);
                } elseif ($isPastDueGrace) {
                    $gracePastDueBills[] = $b;
                }
            }
        }
        unset($b);

        $isMenunggak = $hasEverLunas && count($suspendedBills) > 0;
        $isAktif     = $hasEverLunas && count($suspendedBills) === 0;
        $status      = $isAktif
            ? 'AKTIF'
            : ($isMenunggak ? 'NONAKTIF_MENUNGGAK' : (!empty($bills) ? 'MENUNGGU_AKTIVASI' : 'BELUM_DAFTAR'));

        $isMasaTunggu   = false;
        $tglBisaBayar   = null;
        $sisaHariTunggu = 0;

        $priorityBill = null;
        if (!empty($unpaidBills)) {
            $reversed     = array_reverse($unpaidBills);
            $priorityBill = $reversed[0];
            if (!$hasEverLunas && !empty($priorityBill['is_waiting_14'])) {
                $isMasaTunggu   = true;
                $tglBisaBayar   = (string) ($priorityBill['tgl_bisa_bayar'] ?? '');
                $sisaHariTunggu = max(1, (int) ceil((strtotime($tglBisaBayar) - strtotime($today)) / 86400));
            }
        } elseif (!empty($bills)) {
            $priorityBill = $bills[0];
        }

        return [
            'has_ever_lunas'      => $hasEverLunas,
            'is_aktif'            => $isAktif,
            'is_menunggak'        => $isMenunggak,
            'is_masa_tunggu'      => $isMasaTunggu,
            'tgl_bisa_bayar'      => $tglBisaBayar,
            'sisa_hari_tunggu'    => $sisaHariTunggu,
            'is_lewat_tgl10'      => count($gracePastDueBills) > 0,
            'status_kepesertaan'  => $status,
            'jumlah_tunggakan'    => count($suspendedBills),
            'total_tunggakan'     => $totalTunggakan,
            'total_belum_bayar'   => $totalBelumBayar,
            'bulan_terbayar_muka' => $advancePaidCount,
            'lunas_sampai_label'  => $maxPaidPeriode !== '' ? $this->formatPeriodeLabel($maxPaidPeriode) : null,
            'tagihan_prioritas'   => $priorityBill,
            'tagihan_belum_lunas' => array_reverse($unpaidBills),
            'riwayat_tagihan'     => $bills,
        ];
    }

    public function buildCheckoutPlan(string $nik, int $extraMonths = 0): array
    {
        $db = $this->db();

        $pendaftar = $db->table('pendaftar p')
            ->select('p.*, k.iuran_perbulan')
            ->join('kelas k', 'k.kelas_rawat = p.kelas_rawat', 'left')
            ->where('p.nik_pendaftar', $nik)
            ->get()
            ->getRowArray();

        if (!$pendaftar) {
            return ['allowed' => false, 'message' => 'Data kepesertaan JKN tidak ditemukan.'];
        }

        $verif = $db->table('verifikasi_pendaftaran')
            ->where('nik_pendaftar', $nik)
            ->orderBy('tgl_verifikasi', 'DESC')
            ->get()
            ->getRowArray();

        if (!$verif || ($verif['status_verifikasi'] ?? '') !== 'diterima') {
            return ['allowed' => false, 'message' => 'Pembayaran hanya dapat dilakukan setelah berkas KYC disetujui petugas.'];
        }

        $summary = $this->getParticipantBillingSummary($nik);

        if (!$summary['has_ever_lunas'] && $summary['is_masa_tunggu']) {
            $tglFmt = !empty($summary['tgl_bisa_bayar'])
                ? date('d M Y', strtotime((string) $summary['tgl_bisa_bayar']))
                : '-';
            return [
                'allowed' => false,
                'reason'  => 'waiting_period',
                'message' => 'Sesuai ketentuan resmi BPJS Kesehatan, iuran pertama dapat dibayarkan mulai '
                    . $tglFmt . ' (H+14 setelah verifikasi, tersisa ' . $summary['sisa_hari_tunggu'] . ' hari).',
            ];
        }

        $iuranBulanan = max(35000, (int) ($pendaftar['iuran_perbulan'] ?? 35000));
        $kelasName    = strtoupper((string) ($pendaftar['kelas_rawat'] ?? '3'));
        $extraMonths  = max(0, min(12, $extraMonths));

        $items        = [];
        $usedPeriodes = [];

        foreach ($summary['tagihan_belum_lunas'] as $bill) {
            if (($bill['status_pembayaran'] ?? '') === 'lunas') {
                continue;
            }
            $per = (string) ($bill['periode_bulan'] ?? date('Y-m'));
            if (isset($usedPeriodes[$per])) {
                continue;
            }
            $usedPeriodes[$per] = true;
            $items[]            = [
                'periode_bulan' => $per,
                'label'         => 'Iuran JKN-KIS Kelas ' . $kelasName . ' (' . $this->formatPeriodeLabel($per) . ')',
                'amount'        => max(1000, (int) ($bill['nominal_iuran'] ?? $iuranBulanan)),
                'existing_id'   => (string) ($bill['id_pembayaran'] ?? ''),
                'is_advance'    => false,
            ];
        }

        $maxPeriode = date('Y-m', strtotime('-1 month'));
        foreach ($summary['riwayat_tagihan'] as $b) {
            $p = (string) ($b['periode_bulan'] ?? '');
            if ($p !== '' && $p > $maxPeriode) {
                $maxPeriode = $p;
            }
        }
        foreach (array_keys($usedPeriodes) as $p) {
            if ($p > $maxPeriode) {
                $maxPeriode = $p;
            }
        }

        if (empty($items) && $extraMonths === 0) {
            $extraMonths = 1;
        }

        $cursorPeriode = $maxPeriode;
        for ($i = 0; $i < $extraMonths && count($items) < 12; $i++) {
            $cursorPeriode = date('Y-m', strtotime($cursorPeriode . '-01 +1 month'));
            if (isset($usedPeriodes[$cursorPeriode])) {
                continue;
            }
            $usedPeriodes[$cursorPeriode] = true;
            $items[]                      = [
                'periode_bulan' => $cursorPeriode,
                'label'         => 'Iuran Di Muka JKN-KIS Kelas ' . $kelasName . ' (' . $this->formatPeriodeLabel($cursorPeriode) . ')',
                'amount'        => $iuranBulanan,
                'existing_id'   => '',
                'is_advance'    => true,
            ];
        }

        if (empty($items)) {
            return ['allowed' => false, 'message' => 'Tidak ada periode tagihan yang dipilih untuk dibayar.'];
        }

        $grossAmount = array_sum(array_map(static fn (array $it): int => (int) $it['amount'], $items));

        return [
            'allowed'      => true,
            'pendaftar'    => $pendaftar,
            'kelas_rawat'  => $kelasName,
            'items'        => $items,
            'periodes'     => array_values(array_map(static fn (array $it): string => (string) $it['periode_bulan'], $items)),
            'jumlah_bulan' => count($items),
            'gross_amount' => $grossAmount,
        ];
    }

    public function formatPeriodeLabel(string $ym): string
    {
        if (!preg_match('/^(\d{4})-(\d{2})$/', $ym, $m)) {
            return $ym;
        }
        $bulan = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
        ];
        return ($bulan[$m[2]] ?? $m[2]) . ' ' . $m[1];
    }

    protected function getLastSyncDate(): string
    {
        $db = $this->db();
        if (!$db->tableExists('site_settings')) {
            return '';
        }
        $row = $db->table('site_settings')
            ->where('setting_key', 'last_billing_sync_date')
            ->get()
            ->getRowArray();

        return trim((string) ($row['setting_value'] ?? ''));
    }

    protected function saveLastSyncDate(string $ymd): void
    {
        $db = $this->db();
        if (!$db->tableExists('site_settings')) {
            return;
        }

        $exists = $db->table('site_settings')
            ->where('setting_key', 'last_billing_sync_date')
            ->countAllResults() > 0;

        $payload = ['setting_value' => $ymd];
        if ($db->fieldExists('updated_at', 'site_settings')) {
            $payload['updated_at'] = date('Y-m-d H:i:s');
        }

        if ($exists) {
            $db->table('site_settings')->where('setting_key', 'last_billing_sync_date')->update($payload);
        } else {
            $payload['setting_key'] = 'last_billing_sync_date';
            $db->table('site_settings')->insert($payload);
        }
    }
}