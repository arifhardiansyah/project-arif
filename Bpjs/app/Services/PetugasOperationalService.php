<?php

namespace App\Services;

use App\Models\UserModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;

class PetugasOperationalService
{
    public function __construct(
        protected ?BaseConnection $db = null,
        protected ?UserModel $userModel = null
    ) {
    }

    protected function db(): BaseConnection
    {
        if ($this->db === null) {
            $this->db = Database::connect();
        }

        return $this->db;
    }

    protected function userModel(): UserModel
    {
        if ($this->userModel === null) {
            $this->userModel = new UserModel();
        }

        return $this->userModel;
    }

    public function getLoggedOfficer(): array
    {
        $session = session();
        $userId  = (int) $session->get('id');
        $user    = $userId > 0 ? $this->userModel()->find($userId) : null;

        if ($user) {
            $session->set([
                'nama_lengkap' => (string) ($user['nama_lengkap'] ?? ''),
                'email'        => (string) ($user['email'] ?? ''),
                'foto_profil'  => (string) ($user['foto_profil'] ?? ''),
            ]);

            return $user;
        }

        return [
            'id'           => $userId,
            'nik'          => (string) ($session->get('nik') ?? '-'),
            'nama_lengkap' => (string) ($session->get('nama_lengkap') ?? 'Petugas'),
            'email'        => (string) ($session->get('email') ?? '-'),
            'foto_profil'  => (string) ($session->get('foto_profil') ?? ''),
            'role'         => (string) ($session->get('role') ?? 'petugas'),
            'kode_cabang'  => null,
            'can_create'   => (int) ($session->get('can_create') ?? 1),
            'can_read'     => (int) ($session->get('can_read') ?? 1),
            'can_update'   => (int) ($session->get('can_update') ?? 1),
            'can_delete'   => (int) ($session->get('can_delete') ?? 1),
        ];
    }

    public function recordActivity(string $aktivitas, string $detail, string $ipAddress, ?string $targetNik = null): void
    {
        try {
            $db = $this->db();
            if (!$db->tableExists('log_aktivitas_petugas')) {
                return;
            }

            $officer = $this->getLoggedOfficer();
            $db->table('log_aktivitas_petugas')->insert([
                'user_id'       => (int) ($officer['id'] ?? 0),
                'nik_petugas'   => (string) ($officer['nik'] ?? '-'),
                'nama_petugas'  => (string) ($officer['nama_lengkap'] ?? 'Petugas'),
                'email_petugas' => (string) ($officer['email'] ?? '-'),
                'kode_cabang'   => !empty($officer['kode_cabang']) ? (string) $officer['kode_cabang'] : 'NASIONAL',
                'aktivitas'     => $aktivitas,
                'target_nik'    => $targetNik,
                'detail'        => mb_strimwidth($detail, 0, 250, '...'),
                'ip_address'    => $ipAddress,
                'created_at'    => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal mencatat log aktivitas petugas: ' . $e->getMessage());
        }
    }

    public function formatAlamat(?array $al): string
    {
        if (!$al) {
            return 'Alamat belum tercatat';
        }

        $parts = array_filter([
            !empty($al['alamat_jalan']) ? ucwords((string) $al['alamat_jalan']) : null,
            !empty($al['rt_rw']) ? 'RT/RW ' . $al['rt_rw'] : null,
            !empty($al['nama_kelurahan']) ? 'Kel. ' . ucwords((string) $al['nama_kelurahan']) : null,
            !empty($al['nama_kecamatan']) ? 'Kec. ' . ucwords((string) $al['nama_kecamatan']) : null,
            !empty($al['nama_kab_kota']) ? ucwords((string) $al['nama_kab_kota']) : null,
            !empty($al['nama_provinsi']) ? ucwords((string) $al['nama_provinsi']) : null,
        ]);

        $out = implode(', ', $parts);
        if (!empty($al['kode_pos'])) {
            $out .= ' (' . $al['kode_pos'] . ')';
        }

        return $out !== '' ? $out : 'Alamat belum tercatat';
    }

    public function resolveOfficerBranchContext(string $requestedCabang = 'SEMUA'): array
    {
        $db   = $this->db();
        $role = strtolower(trim((string) session()->get('role')));

        $hasCabangTable = $db->tableExists('kantor_cabang');
        $cabangList     = $hasCabangTable
            ? $db->table('kantor_cabang')->orderBy('nama_cabang', 'ASC')->get()->getResultArray()
            : [];

        $cabangMap = [];
        foreach ($cabangList as $cb) {
            $cabangMap[(string) $cb['kode_cabang']] = $cb;
        }

        $assignedCabang = '';
        if ($hasCabangTable && $db->fieldExists('kode_cabang', 'users')) {
            $userRow = $db->table('users')
                ->select('kode_cabang')
                ->where('id', (int) session()->get('id'))
                ->get()
                ->getRowArray();

            $assignedCabang = strtoupper(trim((string) ($userRow['kode_cabang'] ?? '')));
        }

        $branchLocked = ($role === 'petugas' && $assignedCabang !== '' && isset($cabangMap[$assignedCabang]));

        if ($branchLocked) {
            $selectedCabang = $assignedCabang;
        } else {
            $reqCabang      = strtoupper(trim($requestedCabang !== '' ? $requestedCabang : 'SEMUA'));
            $selectedCabang = ($reqCabang === 'SEMUA' || isset($cabangMap[$reqCabang])) ? $reqCabang : 'SEMUA';
        }

        $activeCabangInfo = $selectedCabang !== 'SEMUA' && isset($cabangMap[$selectedCabang])
            ? $cabangMap[$selectedCabang]
            : null;

        return [
            'has_cabang_table'   => $hasCabangTable,
            'cabang_list'        => $cabangList,
            'cabang_map'         => $cabangMap,
            'branch_locked'      => $branchLocked,
            'selected_cabang'    => $selectedCabang,
            'active_cabang_info' => $activeCabangInfo,
        ];
    }

    public function collectOperationalData(array $branchCtx): array
    {
        $db             = $this->db();
        $cabangList     = $branchCtx['cabang_list'];
        $cabangMap      = $branchCtx['cabang_map'];
        $selectedCabang = $branchCtx['selected_cabang'];
        $todayYmd       = date('Y-m-d');
        $currentMonth   = date('Y-m');

        $pendaftarRows = $db->table('pendaftar p')
            ->select('p.*, k.iuran_perbulan')
            ->join('kelas k', 'k.kelas_rawat = p.kelas_rawat', 'left')
            ->orderBy('p.tgl_daftar', 'DESC')
            ->get()
            ->getResultArray();

        $verifikasiRows = $db->table('verifikasi_pendaftaran v')
            ->select('v.*, ptg.nama_petugas')
            ->join('petugas ptg', 'ptg.id_petugas = v.id_petugas_verifikator', 'left')
            ->orderBy('v.tgl_verifikasi', 'DESC')
            ->get()
            ->getResultArray();

        $verifMap = [];
        foreach ($verifikasiRows as $v) {
            $k = (string) $v['nik_pendaftar'];
            if (!isset($verifMap[$k])) {
                $verifMap[$k] = $v;
            }
        }

        $hasIuranTable  = $db->tableExists('pembayaran_iuran');
        $pembayaranRows = [];
        if ($hasIuranTable) {
            $bQuery = $db->table('pembayaran_iuran');
            if ($db->fieldExists('periode_bulan', 'pembayaran_iuran')) {
                $bQuery->orderBy('periode_bulan', 'DESC');
            }
            $pembayaranRows = $bQuery->orderBy('tgl_terbit', 'DESC')->get()->getResultArray();
        }

        $bayarListMap = [];
        foreach ($pembayaranRows as $b) {
            $k                  = (string) $b['nik_pendaftar'];
            $bayarListMap[$k][] = $b;
        }

        $cetakRows = $db->table('pencetakan_kartu c')
            ->select('c.*, ptg.nama_petugas')
            ->join('petugas ptg', 'ptg.id_petugas = c.id_petugas_pencetak', 'left')
            ->orderBy('c.tgl_cetak', 'DESC')
            ->get()
            ->getResultArray();

        $cetakMap = [];
        foreach ($cetakRows as $c) {
            $k = (string) $c['nik_pendaftar'];
            if (!isset($cetakMap[$k])) {
                $cetakMap[$k] = $c;
            }
        }

        $alamatMap = [];
        if ($db->tableExists('alamat_peserta')) {
            $alamatRows = $db->table('alamat_peserta a')
                ->select('a.*, kel.nama_kelurahan, kel.kode_pos, kec.nama_kecamatan, kab.nama_kab_kota, prov.nama_provinsi')
                ->join('kelurahan kel', 'kel.kode_kelurahan = a.kode_kelurahan', 'left')
                ->join('kecamatan kec', 'kec.kode_kecamatan = kel.kode_kecamatan', 'left')
                ->join('kabupaten_kota kab', 'kab.kode_kab_kota = kec.kode_kab_kota', 'left')
                ->join('provinsi prov', 'prov.kode_provinsi = kab.kode_provinsi', 'left')
                ->get()
                ->getResultArray();

            foreach ($alamatRows as $al) {
                $k = (string) $al['nik_peserta'];
                if (!isset($alamatMap[$k])) {
                    $alamatMap[$k] = $al;
                }
            }
        }

        $faskesMap = [];
        if ($db->tableExists('detail_faskes_peserta')) {
            $faskesRows = $db->table('detail_faskes_peserta d')
                ->select('d.nik_peserta, f.kode_faskes, f.nama_faskes, f.jenis_faskes, f.alamat')
                ->join('faskes f', 'f.kode_faskes = d.kode_faskes', 'left')
                ->where('d.tgl_selesai IS NULL', null, false)
                ->get()
                ->getResultArray();

            foreach ($faskesRows as $fr) {
                $k               = (string) $fr['nik_peserta'];
                $faskesMap[$k][] = $fr;
            }
        }

        $scopedDaftar         = [];
        $cabangSummary        = [];
        $belumVerif           = 0;
        $diterimaVerif        = 0;
        $ditolak              = 0;
        $belumBayar           = 0;
        $perluKonfirmasiBayar = 0;
        $menunggakTotal       = 0;
        $aktif                = 0;
        $siapCetak            = 0;
        $kartuProses          = 0;
        $kartuDiterima        = 0;
        $totalIuranMasuk      = 0;
        $totalIuranTertunda   = 0;

        foreach ($pendaftarRows as $row) {
            $nik    = (string) $row['nik_pendaftar'];
            $verif  = $verifMap[$nik] ?? null;
            $bills  = $bayarListMap[$nik] ?? [];
            $cetak  = $cetakMap[$nik] ?? null;
            $alamat = $alamatMap[$nik] ?? null;

            $hasEverLunas   = false;
            $overdueBills   = [];
            $gracePastBills = [];
            $unpaidBills    = [];
            $maxPaidPeriode = '';
            $advanceCount   = 0;

            foreach ($bills as $b) {
                $stB      = (string) ($b['status_pembayaran'] ?? 'belum bayar');
                $periodeB = (string) ($b['periode_bulan'] ?? '');
                $jtB      = (string) ($b['jatuh_tempo'] ?? '');

                if ($stB === 'lunas') {
                    $hasEverLunas = true;
                    if ($periodeB > $maxPaidPeriode) {
                        $maxPaidPeriode = $periodeB;
                    }
                    if ($periodeB > $currentMonth) {
                        $advanceCount++;
                    }
                } else {
                    $unpaidBills[] = $b;
                    // Aturan resmi BPJS: nonaktif per tgl 1 bulan berikutnya bila bulan sebelumnya belum dibayar
                    if ($periodeB !== '' && $periodeB < $currentMonth) {
                        $overdueBills[] = $b;
                    } elseif ($periodeB === $currentMonth && $jtB !== '' && $jtB < $todayYmd) {
                        $gracePastBills[] = $b;
                    }
                }
            }

            if (!empty($overdueBills)) {
                $rev   = array_reverse($overdueBills);
                $bayar = $rev[0];
            } elseif (!empty($unpaidBills)) {
                $rev   = array_reverse($unpaidBills);
                $bayar = $rev[0];
            } else {
                $bayar = $bills[0] ?? null;
            }

            $statusVerif  = (string) ($verif['status_verifikasi'] ?? '');
            $statusBayar  = (string) ($bayar['status_pembayaran'] ?? '');
            $tglBisaBayar = (string) ($bayar['tgl_bisa_bayar'] ?? '');
            $isMasaTunggu = ($statusVerif === 'diterima' && !$hasEverLunas && $tglBisaBayar !== '' && $tglBisaBayar > $todayYmd);
            $isMenunggak  = ($statusVerif === 'diterima' && $hasEverLunas && count($overdueBills) > 0);
            $isAktif      = ($statusVerif === 'diterima' && $hasEverLunas && count($overdueBills) === 0);

            $kodeCabang = strtoupper(trim((string) ($row['kode_cabang'] ?? '')));
            $namaCabang = 'Kantor Pusat (Nasional)';
            $kanwil     = 'Nasional';

            if ($kodeCabang !== '' && isset($cabangMap[$kodeCabang])) {
                $namaCabang = (string) $cabangMap[$kodeCabang]['nama_cabang'];
                $kanwil     = (string) $cabangMap[$kodeCabang]['kanwil'];
            } else {
                $provPeserta = strtolower(trim((string) ($alamat['nama_provinsi'] ?? '')));
                $matchedCode = '';
                if ($provPeserta !== '') {
                    foreach ($cabangList as $cb) {
                        $cakupan = strtolower(trim((string) $cb['provinsi_cakupan']));
                        if ($cakupan !== '' && (str_contains($provPeserta, $cakupan) || str_contains($cakupan, $provPeserta))) {
                            $matchedCode = (string) $cb['kode_cabang'];
                            $namaCabang  = (string) $cb['nama_cabang'];
                            $kanwil      = (string) $cb['kanwil'];
                            break;
                        }
                    }
                }
                $kodeCabang = $matchedCode !== '' ? $matchedCode : 'NASIONAL';
            }

            if (!isset($cabangSummary[$kodeCabang])) {
                $cabangSummary[$kodeCabang] = [
                    'kode_cabang' => $kodeCabang,
                    'nama_cabang' => $namaCabang,
                    'kanwil'      => $kanwil,
                    'total'       => 0,
                    'aktif'       => 0,
                    'antrean'     => 0,
                ];
            }
            $cabangSummary[$kodeCabang]['total']++;
            if ($isAktif) {
                $cabangSummary[$kodeCabang]['aktif']++;
            } elseif (!$verif || $isMenunggak) {
                $cabangSummary[$kodeCabang]['antrean']++;
            }

            if ($selectedCabang !== 'SEMUA' && $kodeCabang !== $selectedCabang) {
                continue;
            }

            $row['verifikasi']          = $verif;
            $row['pembayaran']          = $bayar;
            $row['pembayaran_list']     = $bills;
            $row['tunggakan_count']     = count($overdueBills);
            $row['tunggakan_nominal']   = array_sum(array_map(static fn (array $x): int => (int) ($x['nominal_iuran'] ?? 0), $overdueBills));
            $row['is_masa_tunggu']      = $isMasaTunggu;
            $row['tgl_bisa_bayar']      = $tglBisaBayar;
            $row['is_lewat_tgl10']      = count($gracePastBills) > 0;
            $row['bulan_terbayar_muka'] = $advanceCount;
            $row['lunas_sampai']        = $maxPaidPeriode;
            $row['cetak']               = $cetak;
            $row['alamat']              = $alamat;
            $row['alamat_lengkap']      = $this->formatAlamat($alamat);
            $row['faskes']              = $faskesMap[$nik] ?? [];
            $row['kode_cabang']         = $kodeCabang;
            $row['nama_cabang']         = $namaCabang;
            $row['kanwil']              = $kanwil;
            $row['is_menunggak']        = $isMenunggak;
            $row['is_aktif']            = $isAktif;

            if (!$verif) {
                $row['tahap'] = 'Menunggu Verifikasi';
                $belumVerif++;
            } elseif ($statusVerif === 'ditolak') {
                $row['tahap'] = 'Ditolak';
                $ditolak++;
            } else {
                $diterimaVerif++;

                if (!empty($bills)) {
                    foreach ($bills as $b) {
                        if (($b['status_pembayaran'] ?? '') === 'lunas') {
                            $totalIuranMasuk += (int) ($b['nominal_iuran'] ?? 0);
                        } else {
                            $totalIuranTertunda += (int) ($b['nominal_iuran'] ?? 0);
                        }
                    }
                } else {
                    $totalIuranTertunda += (int) ($row['iuran_perbulan'] ?? 0);
                }

                if ($isMenunggak) {
                    $row['tahap'] = 'Nonaktif (Menunggak)';
                    $menunggakTotal++;
                    $belumBayar++;
                } elseif ($isAktif) {
                    $row['tahap'] = 'Aktif';
                    $aktif++;

                    if (!$cetak) {
                        $siapCetak++;
                    } elseif (($cetak['status_cetak'] ?? '') === 'diterima peserta') {
                        $kartuDiterima++;
                    } else {
                        $kartuProses++;
                    }
                } elseif ($isMasaTunggu) {
                    $row['tahap'] = 'Masa Tunggu (H+14)';
                    $belumBayar++;
                } else {
                    $row['tahap'] = 'Menunggu Bayar';
                    $belumBayar++;
                }
            }

            $scopedDaftar[] = $row;
        }

        usort($cabangSummary, static fn ($a, $b) => $b['total'] <=> $a['total']);

        $hariIndo     = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $weeklyDaftar = [];
        $weeklyLunas  = [];
        $maxDaftar    = 1;
        $maxLunas     = 1;

        for ($i = 6; $i >= 0; $i--) {
            $ts    = strtotime("-{$i} days");
            $ymd   = date('Y-m-d', $ts);
            $label = $hariIndo[(int) date('w', $ts)] . ' ' . date('d', $ts);

            $cntDaftar = 0;
            $cntLunas  = 0;
            foreach ($scopedDaftar as $item) {
                if (substr((string) ($item['tgl_daftar'] ?? ''), 0, 10) === $ymd) {
                    $cntDaftar++;
                }
                foreach (($item['pembayaran_list'] ?? []) as $b) {
                    if (($b['status_pembayaran'] ?? '') === 'lunas') {
                        $tglK = substr((string) ($b['tgl_konfirmasi'] ?? $b['tgl_bayar'] ?? ''), 0, 10);
                        if ($tglK === $ymd) {
                            $cntLunas++;
                        }
                    }
                }
            }

            $maxDaftar      = max($maxDaftar, $cntDaftar);
            $maxLunas       = max($maxLunas, $cntLunas);
            $weeklyDaftar[] = ['label' => $label, 'date' => $ymd, 'count' => $cntDaftar];
            $weeklyLunas[]  = ['label' => $label, 'date' => $ymd, 'count' => $cntLunas];
        }

        foreach ($weeklyDaftar as &$wd) {
            $wd['pct'] = $wd['count'] > 0 ? (int) round(($wd['count'] / $maxDaftar) * 100) : 0;
        }
        unset($wd);

        foreach ($weeklyLunas as &$wl) {
            $wl['pct'] = $wl['count'] > 0 ? (int) round(($wl['count'] / $maxLunas) * 100) : 0;
        }
        unset($wl);

        $totalPendaftar = count($scopedDaftar);
        $rasioAktivasi  = $totalPendaftar > 0 ? (int) round(($aktif / $totalPendaftar) * 100) : 0;
        $rasioVerif     = $totalPendaftar > 0 ? (int) round((($diterimaVerif + $ditolak) / $totalPendaftar) * 100) : 0;

        $allPengaduan = $db->tableExists('pengaduan')
            ? $db->table('pengaduan')->orderBy('id', 'DESC')->get()->getResultArray()
            : [];
        $pengaduanAktif = count(array_filter($allPengaduan, static fn ($pg) => ($pg['status'] ?? '') !== 'Selesai'));

        return [
            'has_iuran_table' => $hasIuranTable,
            'scoped_daftar'   => $scopedDaftar,
            'cabang_summary'  => $cabangSummary,
            'all_pengaduan'   => $allPengaduan,
            'weekly_chart'    => [
                'pendaftaran' => $weeklyDaftar,
                'iuran'       => $weeklyLunas,
            ],
            'stats'           => [
                'total_pendaftar'        => $totalPendaftar,
                'belum_verif'            => $belumVerif,
                'diterima_verif'         => $diterimaVerif,
                'ditolak'                => $ditolak,
                'belum_bayar'            => $belumBayar,
                'perlu_konfirmasi_bayar' => $perluKonfirmasiBayar,
                'menunggak_total'        => $menunggakTotal,
                'menunggu_bayar_total'   => $belumBayar,
                'aktif'                  => $aktif,
                'siap_cetak'             => $siapCetak,
                'kartu_proses'           => $kartuProses,
                'kartu_diterima'         => $kartuDiterima,
                'pengaduan_aktif'        => $pengaduanAktif,
                'total_iuran_masuk'      => $totalIuranMasuk,
                'total_iuran_tertunda'   => $totalIuranTertunda,
                'rasio_aktivasi'         => $rasioAktivasi,
                'rasio_verif'            => $rasioVerif,
            ],
        ];
    }

    public function filterDaftar(
        array $rows,
        string $keyword,
        string $statusFilter,
        string $mode,
        string $searchBy = 'all'
    ): array {
        $keywordTrim = trim($keyword);
        $qLower      = strtolower($keywordTrim);
        $qDigits     = preg_replace('/[^0-9]/', '', $keywordTrim);
        $by          = strtolower(trim($searchBy ?: 'all'));

        return array_values(array_filter($rows, static function (array $item) use ($keywordTrim, $qLower, $qDigits, $by, $statusFilter, $mode): bool {
            if ($keywordTrim !== '') {
                $nikRaw   = (string) ($item['nik_pendaftar'] ?? '');
                $nikClean = preg_replace('/[^0-9]/', '', $nikRaw);
                $nama     = strtolower((string) ($item['nama_pendaftar'] ?? ''));
                $noKk     = strtolower((string) ($item['no_kk'] ?? ''));
                $noKis    = strtolower((string) ($item['no_kartu_bpjs'] ?? ''));
                $cabang   = strtolower((string) ($item['nama_cabang'] ?? ''));
                $kodeVa   = strtolower((string) ($item['pembayaran']['kode_iuran'] ?? ''));
                $orderId  = strtolower((string) ($item['pembayaran']['gateway_order_id'] ?? ''));

                if ($by === 'nik') {
                    $target = $qDigits !== '' ? $qDigits : $qLower;
                    if (!str_contains(strtolower($nikRaw), $qLower) && ($target === '' || !str_contains($nikClean, $target))) {
                        return false;
                    }
                } elseif ($by === 'nama') {
                    if (!str_contains($nama, $qLower)) {
                        return false;
                    }
                } elseif ($by === 'kode') {
                    if (!str_contains($kodeVa, $qLower) && !str_contains($noKis, $qLower) && !str_contains($orderId, $qLower)) {
                        return false;
                    }
                } else {
                    $haystack = strtolower($nikRaw . ' ' . $nikClean . ' ' . $nama . ' ' . $noKk . ' ' . $noKis . ' ' . $cabang . ' ' . $kodeVa . ' ' . $orderId);
                    $matchStd = str_contains($haystack, $qLower);
                    $matchDig = ($qDigits !== '' && (str_contains($nikClean, $qDigits) || str_contains($noKis, $qDigits)));
                    if (!$matchStd && !$matchDig) {
                        return false;
                    }
                }
            }

            if ($mode === 'verifikasi' && $statusFilter !== 'Semua') {
                return (string) ($item['verifikasi']['status_verifikasi'] ?? 'belum') === $statusFilter;
            }

            if ($mode === 'iuran') {
                if (($item['verifikasi']['status_verifikasi'] ?? '') !== 'diterima') {
                    return false;
                }
                if ($statusFilter === 'menunggak') {
                    return !empty($item['is_menunggak']);
                }
                if ($statusFilter === 'masa_tunggu') {
                    return !empty($item['is_masa_tunggu']);
                }
                if ($statusFilter === 'lunas') {
                    return !empty($item['is_aktif']);
                }
                if ($statusFilter !== 'Semua') {
                    return (string) ($item['pembayaran']['status_pembayaran'] ?? 'belum bayar') === $statusFilter;
                }
            }

            if ($mode === 'kartu') {
                if (empty($item['is_aktif'])) {
                    return false;
                }
                if ($statusFilter !== 'Semua') {
                    return (string) ($item['cetak']['status_cetak'] ?? 'siap cetak') === $statusFilter;
                }
            }

            return true;
        }));
    }

    public function buildReportDataset(
        array $opData,
        array $branchCtx,
        string $jenis = 'rekap',
        string $status = 'Semua',
        string $keyword = '',
        string $searchBy = 'all',
        string $dateFrom = '',
        string $dateTo = ''
    ): array {
        $jenis      = strtolower(trim($jenis ?: 'rekap'));
        $validJenis = ['rekap', 'iuran', 'verifikasi', 'kartu', 'pengaduan'];
        if (!in_array($jenis, $validJenis, true)) {
            $jenis = 'rekap';
        }

        $dateFrom = preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom) ? $dateFrom : '';
        $dateTo   = preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo) ? $dateTo : '';

        $inDateRange = static function (?string $rawDate) use ($dateFrom, $dateTo): bool {
            if ($dateFrom === '' && $dateTo === '') {
                return true;
            }
            $ymd = substr((string) $rawDate, 0, 10);
            if ($ymd === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $ymd)) {
                return false;
            }
            if ($dateFrom !== '' && $ymd < $dateFrom) {
                return false;
            }
            if ($dateTo !== '' && $ymd > $dateTo) {
                return false;
            }
            return true;
        };

        $cabCode = (string) ($branchCtx['selected_cabang'] ?? 'SEMUA');
        $docCode = sprintf('LAP/JKN/%s/%s/%s', strtoupper($jenis), $cabCode, date('Ymd-His'));

        if ($jenis === 'pengaduan') {
            $items = array_values(array_filter($opData['all_pengaduan'] ?? [], static function (array $pg) use ($keyword, $status, $inDateRange): bool {
                if (!$inDateRange($pg['created_at'] ?? null)) {
                    return false;
                }
                if ($status !== '' && $status !== 'Semua' && strtolower((string) ($pg['status'] ?? '')) !== strtolower($status)) {
                    return false;
                }
                if ($keyword !== '') {
                    $q   = strtolower(trim($keyword));
                    $hay = strtolower(($pg['nama_pelapor'] ?? '') . ' ' . ($pg['nik'] ?? '') . ' ' . ($pg['kategori'] ?? '') . ' ' . ($pg['isi_pengaduan'] ?? ''));
                    if (!str_contains($hay, $q)) {
                        return false;
                    }
                }
                return true;
            }));

            $selesai  = 0;
            $menunggu = 0;
            $rows     = [];
            foreach ($items as $idx => $pg) {
                $st = (string) ($pg['status'] ?? 'Menunggu');
                if (strtolower($st) === 'selesai') {
                    $selesai++;
                } else {
                    $menunggu++;
                }
                $rows[] = [
                    $idx + 1,
                    !empty($pg['created_at']) ? date('d/m/Y H:i', strtotime((string) $pg['created_at'])) : '-',
                    (string) ($pg['nik'] ?: '-'),
                    (string) ($pg['nama_pelapor'] ?? '-'),
                    (string) ($pg['kategori'] ?? 'Umum'),
                    (string) ($pg['isi_pengaduan'] ?? '-'),
                    $st,
                    (string) ($pg['tanggapan_admin'] ?? $pg['balasan'] ?? '-'),
                ];
            }

            return [
                'jenis'         => 'pengaduan',
                'title'         => 'LAPORAN PENGADUAN PESERTA (CARE CENTER 165)',
                'subtitle'      => 'Rekapitulasi tiket keluhan, status penanganan, dan tanggapan petugas',
                'doc_code'      => $docCode,
                'columns'       => [
                    ['label' => 'No', 'type' => 'int', 'align' => 'center'],
                    ['label' => 'Tanggal Lapor', 'type' => 'text'],
                    ['label' => 'NIK Pelapor', 'type' => 'id'],
                    ['label' => 'Nama Pelapor', 'type' => 'text'],
                    ['label' => 'Kategori', 'type' => 'text'],
                    ['label' => 'Uraian Pengaduan', 'type' => 'text'],
                    ['label' => 'Status', 'type' => 'badge', 'align' => 'center'],
                    ['label' => 'Tanggapan Petugas', 'type' => 'text'],
                ],
                'rows'          => $rows,
                'summary_cards' => [
                    ['label' => 'Total Tiket', 'value' => number_format(count($rows))],
                    ['label' => 'Selesai Ditangani', 'value' => number_format($selesai)],
                    ['label' => 'Menunggu / Diproses', 'value' => number_format($menunggu)],
                ],
                'totals_row'    => null,
                'total_count'   => count($rows),
            ];
        }

        $mode     = $jenis === 'rekap' ? 'rekap' : $jenis;
        $filtered = $this->filterDaftar($opData['scoped_daftar'] ?? [], $keyword, $status, $mode, $searchBy);
        $filtered = array_values(array_filter($filtered, static function (array $item) use ($jenis, $inDateRange): bool {
            if ($jenis === 'iuran') {
                $tgl = $item['pembayaran']['tgl_bayar']
                    ?? $item['pembayaran']['tgl_terbit']
                    ?? $item['tgl_daftar']
                    ?? null;
                return $inDateRange($tgl);
            }
            if ($jenis === 'verifikasi') {
                $tgl = $item['verifikasi']['tgl_verifikasi'] ?? $item['tgl_daftar'] ?? null;
                return $inDateRange($tgl);
            }
            if ($jenis === 'kartu') {
                $tgl = $item['cetak']['tgl_cetak'] ?? $item['tgl_daftar'] ?? null;
                return $inDateRange($tgl);
            }
            return $inDateRange($item['tgl_daftar'] ?? null);
        }));

        if ($jenis === 'iuran') {
            $rows          = [];
            $totalNominal  = 0;
            $totalLunas    = 0;
            $totalTertunda = 0;
            $cntLunas      = 0;
            $cntTunggak    = 0;
            $cntBelum      = 0;

            foreach ($filtered as $idx => $item) {
                $bayar    = $item['pembayaran'] ?? [];
                $stBayar  = (string) ($bayar['status_pembayaran'] ?? 'belum bayar');
                $nominal  = (int) ($bayar['nominal_iuran'] ?? ($item['iuran_perbulan'] ?? 0));
                $kodeVa   = (string) ($bayar['kode_iuran'] ?? 'Belum terbit');
                $periode  = (string) ($bayar['periode_bulan'] ?? '');
                $metode   = (string) ($bayar['metode_bayar'] ?? 'Menunggu pembayaran via Gateway');
                $kelas    = strtoupper((string) ($item['kelas_rawat'] ?? '-'));
                $tglBayar = !empty($bayar['tgl_bayar'])
                    ? date('d/m/Y H:i', strtotime((string) $bayar['tgl_bayar']))
                    : (!empty($bayar['tgl_terbit']) ? date('d/m/Y', strtotime((string) $bayar['tgl_terbit'])) : '-');

                $totalNominal += $nominal;
                if (!empty($item['is_menunggak'])) {
                    $totalTertunda += $nominal;
                    $cntTunggak++;
                    $labelSt = 'Nonaktif (Menunggak ' . (int) ($item['tunggakan_count'] ?? 1) . ' bln)';
                } elseif (!empty($item['is_masa_tunggu'])) {
                    $totalTertunda += $nominal;
                    $cntBelum++;
                    $labelSt = 'Masa Tunggu H+14';
                } elseif (!empty($item['is_aktif'])) {
                    $totalLunas += $nominal;
                    $cntLunas++;
                    $labelSt = 'Lunas • Aktif';
                } else {
                    $totalTertunda += $nominal;
                    $cntBelum++;
                    $labelSt = 'Belum Dibayar';
                }

                $rows[] = [
                    $idx + 1,
                    $kodeVa,
                    (string) ($item['nik_pendaftar'] ?? '-'),
                    (string) ($item['nama_pendaftar'] ?? '-'),
                    'JKN-KIS Kelas ' . $kelas . ($periode !== '' ? (' (' . $periode . ')') : ''),
                    (string) ($item['nama_cabang'] ?? '-'),
                    $nominal,
                    $metode,
                    $tglBayar,
                    $labelSt,
                ];
            }

            return [
                'jenis'         => 'iuran',
                'title'         => 'LAPORAN REKONSILIASI IURAN & KEAKTIFAN KIS',
                'subtitle'      => 'Rincian tagihan iuran bulanan, kanal Payment Gateway, dan status keaktifan kepesertaan JKN-KIS',
                'doc_code'      => $docCode,
                'columns'       => [
                    ['label' => 'No', 'type' => 'int', 'align' => 'center'],
                    ['label' => 'Kode VA / Iuran', 'type' => 'id'],
                    ['label' => 'NIK Peserta', 'type' => 'id'],
                    ['label' => 'Nama Peserta', 'type' => 'text'],
                    ['label' => 'Program & Periode', 'type' => 'text'],
                    ['label' => 'Kantor Cabang', 'type' => 'text'],
                    ['label' => 'Nominal Iuran', 'type' => 'currency', 'align' => 'right'],
                    ['label' => 'Kanal Pembayaran', 'type' => 'text'],
                    ['label' => 'Tgl Bayar / Terbit', 'type' => 'text'],
                    ['label' => 'Status Kartu', 'type' => 'badge', 'align' => 'center'],
                ],
                'rows'          => $rows,
                'summary_cards' => [
                    ['label' => 'Total Tagihan', 'value' => number_format(count($rows)) . ' Peserta'],
                    ['label' => 'Lunas & Aktif', 'value' => number_format($cntLunas) . ' (Rp ' . number_format($totalLunas, 0, ',', '.') . ')'],
                    ['label' => 'Menunggak / Belum Bayar', 'value' => number_format($cntTunggak + $cntBelum) . ' (Rp ' . number_format($totalTertunda, 0, ',', '.') . ')'],
                ],
                'totals_row'    => [
                    '', 'TOTAL REKAPITULASI IURAN', '', '', '', '',
                    'Rp ' . number_format($totalNominal, 0, ',', '.'),
                    'Lunas: Rp ' . number_format($totalLunas, 0, ',', '.'),
                    'Tertunda: Rp ' . number_format($totalTertunda, 0, ',', '.'),
                    count($rows) . ' Data',
                ],
                'total_count'   => count($rows),
            ];
        }

        if ($jenis === 'verifikasi') {
            $rows      = [];
            $cntTerima = 0;
            $cntTolak  = 0;
            $cntBelum  = 0;

            foreach ($filtered as $idx => $item) {
                $v     = $item['verifikasi'] ?? null;
                $st    = (string) ($v['status_verifikasi'] ?? 'belum');
                $label = $st === 'diterima' ? 'Diterima' : ($st === 'ditolak' ? 'Ditolak' : 'Menunggu Verifikasi');
                if ($st === 'diterima') {
                    $cntTerima++;
                } elseif ($st === 'ditolak') {
                    $cntTolak++;
                } else {
                    $cntBelum++;
                }

                $rows[] = [
                    $idx + 1,
                    !empty($item['tgl_daftar']) ? date('d/m/Y', strtotime((string) $item['tgl_daftar'])) : '-',
                    (string) ($item['nik_pendaftar'] ?? '-'),
                    (string) ($item['no_kk'] ?? '-'),
                    (string) ($item['nama_pendaftar'] ?? '-'),
                    'Kelas ' . strtoupper((string) ($item['kelas_rawat'] ?? '-')),
                    (string) ($item['nama_cabang'] ?? '-'),
                    $label,
                    (string) ($v['nama_petugas'] ?? '-'),
                    (string) ($v['keterangan_verifikasi'] ?? $v['catatan_verifikasi'] ?? '-'),
                ];
            }

            return [
                'jenis'         => 'verifikasi',
                'title'         => 'LAPORAN VERIFIKASI BERKAS PENDAFTARAN JKN (KYC)',
                'subtitle'      => 'Rekap status pemeriksaan identitas NIK, Kartu Keluarga, dan kelayakan kepesertaan',
                'doc_code'      => $docCode,
                'columns'       => [
                    ['label' => 'No', 'type' => 'int', 'align' => 'center'],
                    ['label' => 'Tgl Daftar', 'type' => 'text'],
                    ['label' => 'NIK', 'type' => 'id'],
                    ['label' => 'No. KK', 'type' => 'id'],
                    ['label' => 'Nama Pendaftar', 'type' => 'text'],
                    ['label' => 'Kelas', 'type' => 'text', 'align' => 'center'],
                    ['label' => 'Kantor Cabang', 'type' => 'text'],
                    ['label' => 'Status KYC', 'type' => 'badge', 'align' => 'center'],
                    ['label' => 'Verifikator', 'type' => 'text'],
                    ['label' => 'Catatan', 'type' => 'text'],
                ],
                'rows'          => $rows,
                'summary_cards' => [
                    ['label' => 'Total Berkas', 'value' => number_format(count($rows))],
                    ['label' => 'Diterima', 'value' => number_format($cntTerima)],
                    ['label' => 'Menunggu / Ditolak', 'value' => number_format($cntBelum) . ' / ' . number_format($cntTolak)],
                ],
                'totals_row'    => null,
                'total_count'   => count($rows),
            ];
        }

        if ($jenis === 'kartu') {
            $rows        = [];
            $cntSiap     = 0;
            $cntProses   = 0;
            $cntDiterima = 0;

            foreach ($filtered as $idx => $item) {
                $c  = $item['cetak'] ?? null;
                $st = (string) ($c['status_cetak'] ?? 'siap cetak');
                if (!$c) {
                    $cntSiap++;
                    $label = 'Siap Cetak';
                } elseif ($st === 'diterima peserta') {
                    $cntDiterima++;
                    $label = 'Diterima Peserta';
                } else {
                    $cntProses++;
                    $label = ucwords($st);
                }

                $rows[] = [
                    $idx + 1,
                    (string) ($item['no_kartu_bpjs'] ?? '-'),
                    (string) ($item['nik_pendaftar'] ?? '-'),
                    (string) ($item['nama_pendaftar'] ?? '-'),
                    'Kelas ' . strtoupper((string) ($item['kelas_rawat'] ?? '-')),
                    (string) ($item['nama_cabang'] ?? '-'),
                    (string) ($item['alamat_lengkap'] ?? '-'),
                    !empty($c['tgl_cetak']) ? date('d/m/Y', strtotime((string) $c['tgl_cetak'])) : '-',
                    (string) ($c['nama_petugas'] ?? '-'),
                    $label,
                ];
            }

            return [
                'jenis'         => 'kartu',
                'title'         => 'LAPORAN PENCETAKAN & DISTRIBUSI KARTU INDONESIA SEHAT (KIS)',
                'subtitle'      => 'Monitoring antrean cetak kartu fisik, pengiriman kurir, dan penerimaan oleh peserta aktif',
                'doc_code'      => $docCode,
                'columns'       => [
                    ['label' => 'No', 'type' => 'int', 'align' => 'center'],
                    ['label' => 'No. Kartu KIS', 'type' => 'id'],
                    ['label' => 'NIK Peserta', 'type' => 'id'],
                    ['label' => 'Nama Peserta', 'type' => 'text'],
                    ['label' => 'Kelas', 'type' => 'text', 'align' => 'center'],
                    ['label' => 'Kantor Cabang', 'type' => 'text'],
                    ['label' => 'Alamat Pengiriman', 'type' => 'text'],
                    ['label' => 'Tgl Cetak', 'type' => 'text'],
                    ['label' => 'Petugas Cetak', 'type' => 'text'],
                    ['label' => 'Status Kartu', 'type' => 'badge', 'align' => 'center'],
                ],
                'rows'          => $rows,
                'summary_cards' => [
                    ['label' => 'Total Peserta Aktif', 'value' => number_format(count($rows))],
                    ['label' => 'Siap Cetak / Proses', 'value' => number_format($cntSiap) . ' / ' . number_format($cntProses)],
                    ['label' => 'Diterima Peserta', 'value' => number_format($cntDiterima)],
                ],
                'totals_row'    => null,
                'total_count'   => count($rows),
            ];
        }

        $rows            = [];
        $cntAktif        = 0;
        $totalIuranLunas = 0;

        foreach ($filtered as $idx => $item) {
            $bayar   = $item['pembayaran'] ?? null;
            $verif   = $item['verifikasi'] ?? null;
            $cetak   = $item['cetak'] ?? null;
            $nominal = (int) ($bayar['nominal_iuran'] ?? ($item['iuran_perbulan'] ?? 0));

            if (!empty($item['is_aktif'])) {
                $cntAktif++;
            }
            foreach (($item['pembayaran_list'] ?? []) as $b) {
                if (($b['status_pembayaran'] ?? '') === 'lunas') {
                    $totalIuranLunas += (int) ($b['nominal_iuran'] ?? 0);
                }
            }

            $rows[] = [
                $idx + 1,
                !empty($item['tgl_daftar']) ? date('d/m/Y', strtotime((string) $item['tgl_daftar'])) : '-',
                (string) ($item['nik_pendaftar'] ?? '-'),
                (string) ($item['nama_pendaftar'] ?? '-'),
                (string) ($item['no_kartu_bpjs'] ?? '-'),
                'Kelas ' . strtoupper((string) ($item['kelas_rawat'] ?? '-')),
                (string) ($item['nama_cabang'] ?? '-'),
                ucwords((string) ($verif['status_verifikasi'] ?? 'Belum Verif')),
                ucwords((string) ($bayar['status_pembayaran'] ?? 'Belum Bayar')),
                $nominal,
                ucwords((string) ($cetak['status_cetak'] ?? (!empty($item['is_aktif']) ? 'Siap Cetak' : '-'))),
                (string) ($item['tahap'] ?? '-'),
            ];
        }

        return [
            'jenis'         => 'rekap',
            'title'         => 'LAPORAN REKAPITULASI OPERASIONAL KEPESERTAAN JKN-KIS',
            'subtitle'      => 'Ringkasan menyeluruh pendaftaran, verifikasi KYC, rekonsiliasi iuran otomatis, dan distribusi kartu KIS',
            'doc_code'      => $docCode,
            'columns'       => [
                ['label' => 'No', 'type' => 'int', 'align' => 'center'],
                ['label' => 'Tgl Daftar', 'type' => 'text'],
                ['label' => 'NIK', 'type' => 'id'],
                ['label' => 'Nama Peserta', 'type' => 'text'],
                ['label' => 'No. Kartu KIS', 'type' => 'id'],
                ['label' => 'Kelas', 'type' => 'text', 'align' => 'center'],
                ['label' => 'Kantor Cabang', 'type' => 'text'],
                ['label' => 'Verifikasi', 'type' => 'text'],
                ['label' => 'Iuran VA', 'type' => 'text'],
                ['label' => 'Nominal', 'type' => 'currency', 'align' => 'right'],
                ['label' => 'Kartu KIS', 'type' => 'text'],
                ['label' => 'Status Akhir', 'type' => 'badge', 'align' => 'center'],
            ],
            'rows'          => $rows,
            'summary_cards' => [
                ['label' => 'Total Pendaftar', 'value' => number_format(count($rows)) . ' Orang'],
                ['label' => 'Kepesertaan Aktif', 'value' => number_format($cntAktif) . ' Orang'],
                ['label' => 'Iuran Lunas Terkonfirmasi', 'value' => 'Rp ' . number_format($totalIuranLunas, 0, ',', '.')],
            ],
            'totals_row'    => [
                '', 'TOTAL REKAP', '', '', '', '', '', '', '',
                'Rp ' . number_format($totalIuranLunas, 0, ',', '.'),
                'Aktif: ' . $cntAktif,
                count($rows) . ' Data',
            ],
            'total_count'   => count($rows),
        ];
    }

    public function paginateArray(array $rows, int $requestedPage = 1, int $perPage = 15): array
    {
        $perPage    = max(1, $perPage);
        $totalItems = count($rows);
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $page       = min(max(1, $requestedPage), $totalPages);
        $offset     = ($page - 1) * $perPage;
        $items      = array_slice($rows, $offset, $perPage);

        return [
            'items'      => $items,
            'pagination' => [
                'current_page' => $page,
                'per_page'     => $perPage,
                'total_items'  => $totalItems,
                'total_pages'  => $totalPages,
                'from'         => $totalItems > 0 ? ($offset + 1) : 0,
                'to'           => $totalItems > 0 ? ($offset + count($items)) : 0,
            ],
        ];
    }

    public function getPetugasByPeran(string $peran): array
    {
        return $this->db()->table('petugas')
            ->where('peran_petugas', $peran)
            ->get()
            ->getResultArray();
    }

    public function getRecentLogsForOfficer(int $officerId, int $limit = 25): array
    {
        $db = $this->db();
        if (!$db->tableExists('log_aktivitas_petugas')) {
            return ['has_log_table' => false, 'logs' => []];
        }

        $logs = $db->table('log_aktivitas_petugas')
            ->where('user_id', $officerId)
            ->orderBy('id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();

        return ['has_log_table' => true, 'logs' => $logs];
    }
}