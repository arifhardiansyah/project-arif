<?php

namespace App\Controllers;

use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Config\Services;

class KeluargaController extends BaseController
{
    protected function jsonFeedback(bool $ok, string $message, array $extra = [], int $statusCode = 200)
    {
        return $this->response->setStatusCode($statusCode)->setJSON(array_merge([
            'ok'         => $ok,
            'message'    => $message,
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash(),
        ], $extra));
    }

    protected function requireLogin()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            if ($this->request->isAJAX()) {
                return $this->jsonFeedback(false, 'Sesi login Anda telah berakhir. Silakan login kembali.', [], 401);
            }
            $session->set('intended_url', '/dashboard/keluarga');
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu untuk mengakses menu Anggota Keluarga.');
        }

        return null;
    }

    protected function buildVirtualKisNumber(string $nikAnggota): string
    {
        $hashDigits = sprintf('%010u', crc32('KIS-KK-' . $nikAnggota));
        return '000' . substr($hashDigits, 0, 10);
    }

    protected function fetchAlamatAktif(BaseConnection $db, string $nik): ?array
    {
        if (!$db->tableExists('alamat_peserta')) {
            return null;
        }

        return $db->table('alamat_peserta a')
            ->select('a.*, kel.nama_kelurahan, kel.kode_pos, kec.nama_kecamatan, kab.nama_kab_kota, prov.nama_provinsi')
            ->join('kelurahan kel', 'kel.kode_kelurahan = a.kode_kelurahan', 'left')
            ->join('kecamatan kec', 'kec.kode_kecamatan = kel.kode_kecamatan', 'left')
            ->join('kabupaten_kota kab', 'kab.kode_kab_kota = kec.kode_kab_kota', 'left')
            ->join('provinsi prov', 'prov.kode_provinsi = kab.kode_provinsi', 'left')
            ->where('a.nik_peserta', $nik)
            ->where('a.jenis_alamat', 'tempat tinggal')
            ->get()
            ->getRowArray();
    }

    protected function fetchFaskesAktif(BaseConnection $db, string $nik): array
    {
        if (!$db->tableExists('detail_faskes_peserta') || !$db->tableExists('faskes')) {
            return [];
        }

        return $db->table('detail_faskes_peserta d')
            ->select('d.*, f.nama_faskes, f.jenis_faskes, f.alamat')
            ->join('faskes f', 'f.kode_faskes = d.kode_faskes', 'inner')
            ->where('d.nik_peserta', $nik)
            ->where('d.tgl_selesai IS NULL', null, false)
            ->get()
            ->getResultArray();
    }

    protected function extractPrimaryFktpName(array $faskesList): string
    {
        foreach ($faskesList as $fa) {
            if (strtolower((string) ($fa['jenis_faskes'] ?? '')) !== 'dokter gigi' && !empty($fa['nama_faskes'])) {
                return ucwords((string) $fa['nama_faskes']);
            }
        }
        return 'Belum terdaftar';
    }

    protected function loadOwnerContext(string $sessionNik): array
    {
        /** @var BaseConnection $db */
        $db = Database::connect();

        // 1. Cek apakah akun yang login terdaftar langsung sebagai pendaftar
        $pendaftar = $db->table('pendaftar p')
            ->select('p.*, k.iuran_perbulan')
            ->join('kelas k', 'k.kelas_rawat = p.kelas_rawat', 'left')
            ->where('p.nik_pendaftar', $sessionNik)
            ->get()
            ->getRowArray();

        $isPrimaryOwner     = $pendaftar !== null;
        $isDependentAccount = false;
        $currentMemberRow   = null;
        $ownerNik           = $sessionNik;

        // 2. Arah 2: Jika belum ada di `pendaftar`, cek otomatis apakah NIK sudah didaftarkan sebagai anggota keluarga 1 KK
        if (!$pendaftar && $db->tableExists('anggota_keluarga')) {
            $asMember = $db->table('anggota_keluarga')
                ->where('nik_anggota', $sessionNik)
                ->get()
                ->getRowArray();

            if ($asMember) {
                $ownerNik = trim((string) ($asMember['nik_pendaftar'] ?? ''));
                $parent   = $db->table('pendaftar p')
                    ->select('p.*, k.iuran_perbulan')
                    ->join('kelas k', 'k.kelas_rawat = p.kelas_rawat', 'left')
                    ->where('p.nik_pendaftar', $ownerNik)
                    ->get()
                    ->getRowArray();

                if ($parent) {
                    $pendaftar          = $parent;
                    $isDependentAccount = true;
                    $currentMemberRow   = $asMember;
                }
            }
        }

        $anggotaList        = [];
        $anggotaMandiriList = [];
        $alamatAktif        = null;
        $faskesAktif        = [];
        $billingSum         = ['is_aktif' => false, 'is_menunggak' => false, 'jumlah_tunggakan' => 0, 'total_tunggakan' => 0];

        if ($pendaftar) {
            $noKk        = trim((string) ($pendaftar['no_kk'] ?? ''));
            $alamatAktif = $this->fetchAlamatAktif($db, $ownerNik);
            $faskesAktif = $this->fetchFaskesAktif($db, $ownerNik);
            $billingSum  = Services::billingCycle()->getParticipantBillingSummary($ownerNik);

            // Daftar anggota keluarga tanggungan (manual) di bawah pendaftar utama
            if ($db->tableExists('anggota_keluarga')) {
                $anggotaList = $db->table('anggota_keluarga')
                    ->where('nik_pendaftar', $ownerNik)
                    ->orderBy('tgl_lahir_anggota', 'ASC')
                    ->get()
                    ->getResultArray();

                // Tandai apakah anggota sudah memiliki akun login portal sendiri
                $memberNiks = array_values(array_filter(array_map(
                    static fn (array $r): string => trim((string) ($r['nik_anggota'] ?? '')),
                    $anggotaList
                )));
                $registeredUserNiks = [];
                if (!empty($memberNiks) && $db->tableExists('users')) {
                    $uRows = $db->table('users')
                        ->select('nik')
                        ->whereIn('nik', $memberNiks)
                        ->get()
                        ->getResultArray();
                    foreach ($uRows as $ur) {
                        $registeredUserNiks[trim((string) ($ur['nik'] ?? ''))] = true;
                    }
                }

                foreach ($anggotaList as &$ag) {
                    $nikAg                  = trim((string) ($ag['nik_anggota'] ?? ''));
                    $ag['no_kartu_virtual'] = $this->buildVirtualKisNumber($nikAg);
                    $ag['has_portal_user']  = isset($registeredUserNiks[$nikAg]);
                    $ag['is_self']          = ($nikAg === $sessionNik);
                }
                unset($ag);
            }

            // Arah 1: Deteksi otomatis anggota lain yang mendaftar akun JKN mandiri dengan No. KK yang sama
            if ($noKk !== '') {
                $sameKkRows = $db->table('pendaftar p')
                    ->select('p.*, k.iuran_perbulan')
                    ->join('kelas k', 'k.kelas_rawat = p.kelas_rawat', 'left')
                    ->where('p.no_kk', $noKk)
                    ->where('p.nik_pendaftar !=', $ownerNik)
                    ->orderBy('p.tgl_daftar', 'ASC')
                    ->get()
                    ->getResultArray();

                foreach ($sameKkRows as $row) {
                    $mNik   = trim((string) ($row['nik_pendaftar'] ?? ''));
                    $mBill  = Services::billingCycle()->getParticipantBillingSummary($mNik);
                    $mVerif = $db->tableExists('verifikasi_pendaftaran')
                        ? $db->table('verifikasi_pendaftaran')
                            ->where('nik_pendaftar', $mNik)
                            ->orderBy('tgl_verifikasi', 'DESC')
                            ->get()
                            ->getRowArray()
                        : null;
                    $mFaskes = $this->fetchFaskesAktif($db, $mNik);

                    $statusLabel = 'Menunggu Aktivasi';
                    $statusClass = 'bg-warning-subtle text-warning-emphasis';
                    if (!empty($mBill['is_aktif'])) {
                        $statusLabel = 'Aktif JKN';
                        $statusClass = 'bg-success-subtle text-success';
                    } elseif (!empty($mBill['is_menunggak'])) {
                        $statusLabel = 'Nonaktif Menunggak';
                        $statusClass = 'bg-danger-subtle text-danger';
                    } elseif (($mVerif['status_verifikasi'] ?? '') === 'ditolak') {
                        $statusLabel = 'Verifikasi Ditolak';
                        $statusClass = 'bg-danger-subtle text-danger';
                    }

                    $anggotaMandiriList[] = [
                        'nik_pendaftar'       => $mNik,
                        'no_kartu_bpjs'       => (string) ($row['no_kartu_bpjs'] ?? '-'),
                        'nama_pendaftar'      => (string) ($row['nama_pendaftar'] ?? '-'),
                        'jenis_kelamin'       => (string) ($row['jenis_kelamin'] ?? 'l'),
                        'tgl_lahir_pendaftar' => (string) ($row['tgl_lahir_pendaftar'] ?? ''),
                        'no_hp'               => (string) ($row['no_hp'] ?? ''),
                        'kelas_rawat'         => (string) ($row['kelas_rawat'] ?? '-'),
                        'iuran_perbulan'      => (int) ($row['iuran_perbulan'] ?? 0),
                        'status_label'        => $statusLabel,
                        'status_class'        => $statusClass,
                        'is_aktif'            => !empty($mBill['is_aktif']),
                        'is_menunggak'        => !empty($mBill['is_menunggak']),
                        'fktp_nama'           => $this->extractPrimaryFktpName($mFaskes),
                        'is_self'             => ($mNik === $sessionNik),
                    ];
                }
            }
        }

        $tarifPerJiwa       = max(0, (int) ($pendaftar['iuran_perbulan'] ?? 0));
        $jumlahTanggungan   = count($anggotaList);
        $jumlahMandiri      = count($anggotaMandiriList);
        $totalJiwa          = $pendaftar ? (1 + $jumlahTanggungan + $jumlahMandiri) : 0;
        $jiwaDitanggung     = $pendaftar ? (1 + $jumlahTanggungan) : 0;

        return [
            'session_nik'          => $sessionNik,
            'owner_nik'            => $ownerNik,
            'is_primary_owner'     => $isPrimaryOwner,
            'is_dependent_account' => $isDependentAccount,
            'current_member'       => $currentMemberRow,
            'pendaftar'            => $pendaftar,
            'anggota_list'         => $anggotaList,
            'anggota_mandiri_list' => $anggotaMandiriList,
            'alamat_aktif'         => $alamatAktif,
            'faskes_aktif'         => $faskesAktif,
            'tarif_per_jiwa'       => $tarifPerJiwa,
            'jumlah_tanggungan'    => $jumlahTanggungan,
            'jumlah_mandiri'       => $jumlahMandiri,
            'total_jiwa'           => $totalJiwa,
            'jiwa_ditanggung'      => $jiwaDitanggung,
            'estimasi_iuran_kk'    => $tarifPerJiwa * $jiwaDitanggung,
            'is_aktif'             => !empty($billingSum['is_aktif']),
            'is_menunggak'         => !empty($billingSum['is_menunggak']),
            'jumlah_tunggakan'     => (int) ($billingSum['jumlah_tunggakan'] ?? 0),
            'total_tunggakan'      => (int) ($billingSum['total_tunggakan'] ?? 0),
        ];
    }

    public function index()
    {
        if ($res = $this->requireLogin()) {
            return $res;
        }

        $nik = trim((string) session()->get('nik'));
        $ctx = $this->loadOwnerContext($nik);

        return view('dashboard/keluarga', array_merge($ctx, [
            'title' => 'Anggota Keluarga (1 KK) - Portal BPJS Kesehatan',
        ]));
    }

    public function store()
    {
        if ($res = $this->requireLogin()) {
            return $res;
        }

        $isAjax = $this->request->isAJAX();
        $nik    = trim((string) session()->get('nik'));
        /** @var BaseConnection $db */
        $db = Database::connect();

        $pendaftar = $db->table('pendaftar')->where('nik_pendaftar', $nik)->get()->getRowArray();
        if (!$pendaftar) {
            $msg = 'Hanya akun Pendaftar Utama KK yang dapat menambahkan anggota keluarga baru.';
            return $isAjax
                ? $this->jsonFeedback(false, $msg, [], 403)
                : redirect()->to('/dashboard/keluarga')->with('error', $msg);
        }

        $rules = [
            'nik_anggota'           => 'required|numeric|min_length[16]|max_length[16]',
            'nama_anggota'          => 'required|min_length[3]|max_length[100]',
            'hubungan_keluarga'     => 'required|in_list[suami,istri,anak,anggota keluarga lainnya]',
            'tgl_lahir_anggota'     => 'required|valid_date[Y-m-d]',
            'jenis_kelamin_anggota' => 'required|in_list[l,p]',
            'no_telepon_anggota'    => 'permit_empty|max_length[20]',
            'kewarganegaraan'       => 'required|in_list[wni,wna]',
            'kebangsaan'            => 'required|max_length[30]',
        ];

        if (!$this->validate($rules)) {
            $err = implode(' ', $this->validator->getErrors());
            return $isAjax
                ? $this->jsonFeedback(false, $err, [], 422)
                : redirect()->back()->withInput()->with('error', $err);
        }

        $nikAnggota = trim((string) $this->request->getPost('nik_anggota'));
        $tglLahir   = trim((string) $this->request->getPost('tgl_lahir_anggota'));
        $ownerNoKk  = trim((string) ($pendaftar['no_kk'] ?? ''));

        if ($nikAnggota === $nik) {
            $msg = 'NIK anggota keluarga tidak boleh sama dengan NIK pendaftar utama.';
            return $isAjax
                ? $this->jsonFeedback(false, $msg, [], 422)
                : redirect()->back()->withInput()->with('error', $msg);
        }

        if ($tglLahir > date('Y-m-d')) {
            $msg = 'Tanggal lahir anggota keluarga tidak boleh melebihi tanggal hari ini.';
            return $isAjax
                ? $this->jsonFeedback(false, $msg, [], 422)
                : redirect()->back()->withInput()->with('error', $msg);
        }

        // Cek apakah sudah mendaftar mandiri di tabel `pendaftar`
        $existingPendaftar = $db->table('pendaftar')
            ->where('nik_pendaftar', $nikAnggota)
            ->get()
            ->getRowArray();

        if ($existingPendaftar) {
            $sameKk = ($ownerNoKk !== '' && trim((string) ($existingPendaftar['no_kk'] ?? '')) === $ownerNoKk);
            $msg    = $sameKk
                ? 'NIK ' . $nikAnggota . ' sudah terdeteksi otomatis dalam 1 KK Anda melalui pendaftaran mandiri, sehingga tidak perlu ditambahkan ulang.'
                : 'NIK ' . $nikAnggota . ' sudah terdaftar sebagai peserta JKN-KIS pada Nomor KK lain.';

            return $isAjax
                ? $this->jsonFeedback(false, $msg, [], 422)
                : redirect()->back()->withInput()->with('error', $msg);
        }

        if ($db->table('anggota_keluarga')->where('nik_anggota', $nikAnggota)->countAllResults() > 0) {
            $msg = 'NIK ' . $nikAnggota . ' sudah tercatat sebagai anggota keluarga JKN-KIS.';
            return $isAjax
                ? $this->jsonFeedback(false, $msg, [], 422)
                : redirect()->back()->withInput()->with('error', $msg);
        }

        $kewarganegaraan = strtolower(trim((string) $this->request->getPost('kewarganegaraan')));
        $kebangsaanInput = trim((string) $this->request->getPost('kebangsaan'));
        $kebangsaan      = $kewarganegaraan === 'wni' ? 'Indonesia' : ($kebangsaanInput !== '' ? $kebangsaanInput : 'Asing');
        $noTelp          = trim((string) $this->request->getPost('no_telepon_anggota'));

        $rowInsert = [
            'nik_anggota'           => $nikAnggota,
            'nik_pendaftar'         => $nik,
            'nama_anggota'          => strtolower(trim((string) $this->request->getPost('nama_anggota'))),
            'hubungan_keluarga'     => strtolower(trim((string) $this->request->getPost('hubungan_keluarga'))),
            'tgl_lahir_anggota'     => $tglLahir,
            'jenis_kelamin_anggota' => strtolower(trim((string) $this->request->getPost('jenis_kelamin_anggota'))),
            'no_telepon_anggota'    => $noTelp !== '' ? $noTelp : null,
            'kewarganegaraan'       => $kewarganegaraan,
            'kebangsaan'            => $kebangsaan,
        ];

        try {
            $db->transException(true)->transStart();

            if ($db->table('peserta')->where('nik_peserta', $nikAnggota)->countAllResults() === 0) {
                $db->table('peserta')->insert([
                    'nik_peserta'   => $nikAnggota,
                    'jenis_peserta' => 'anggota keluarga',
                ]);
            }

            $db->table('anggota_keluarga')->insert($rowInsert);

            if ($db->tableExists('detail_faskes_peserta')) {
                $ownerFaskes = $db->table('detail_faskes_peserta')
                    ->where('nik_peserta', $nik)
                    ->where('tgl_selesai IS NULL', null, false)
                    ->get()
                    ->getResultArray();

                $today = date('Y-m-d');
                foreach ($ownerFaskes as $of) {
                    $db->table('detail_faskes_peserta')->insert([
                        'id_detail'   => 'df' . bin2hex(random_bytes(4)),
                        'nik_peserta' => $nikAnggota,
                        'kode_faskes' => (string) $of['kode_faskes'],
                        'tgl_mulai'   => $today,
                        'tgl_selesai' => null,
                    ]);
                }
            }

            $db->transComplete();
        } catch (\Throwable $e) {
            log_message('error', 'KeluargaController::store gagal: ' . $e->getMessage());
            $msg = 'Gagal menambahkan anggota keluarga: ' . $e->getMessage();
            return $isAjax
                ? $this->jsonFeedback(false, $msg, [], 500)
                : redirect()->back()->withInput()->with('error', $msg);
        }

        $ctx            = $this->loadOwnerContext($nik);
        $hasPortalUser  = $db->tableExists('users')
            && $db->table('users')->where('nik', $nikAnggota)->countAllResults() > 0;
        $msg            = 'Anggota keluarga ' . ucwords($rowInsert['nama_anggota']) . ' berhasil didaftarkan dalam 1 KK.';

        if ($isAjax) {
            return $this->jsonFeedback(true, $msg, [
                'item'              => array_merge($rowInsert, [
                    'nama_display'     => ucwords($rowInsert['nama_anggota']),
                    'hubungan_display' => ucwords($rowInsert['hubungan_keluarga']),
                    'tgl_lahir_fmt'    => date('d M Y', strtotime($tglLahir)),
                    'no_kartu_virtual' => $this->buildVirtualKisNumber($nikAnggota),
                    'has_portal_user'  => $hasPortalUser,
                    'kartu_url'        => base_url('dashboard/keluarga/kartu/' . $nikAnggota),
                    'update_url'       => base_url('dashboard/keluarga/update/' . $nikAnggota),
                    'delete_url'       => base_url('dashboard/keluarga/delete/' . $nikAnggota),
                ]),
                'total_jiwa'        => $ctx['total_jiwa'],
                'total_tanggungan'  => $ctx['jumlah_tanggungan'],
                'total_mandiri'     => $ctx['jumlah_mandiri'],
                'jiwa_ditanggung'   => $ctx['jiwa_ditanggung'],
                'estimasi_iuran_kk' => $ctx['estimasi_iuran_kk'],
            ]);
        }

        return redirect()->to('/dashboard/keluarga')->with('success', $msg);
    }

    public function update(string $nikAnggota)
    {
        if ($res = $this->requireLogin()) {
            return $res;
        }

        $isAjax     = $this->request->isAJAX();
        $nik        = trim((string) session()->get('nik'));
        $nikAnggota = trim($nikAnggota);

        /** @var BaseConnection $db */
        $db       = Database::connect();
        $existing = $db->table('anggota_keluarga')
            ->where('nik_anggota', $nikAnggota)
            ->where('nik_pendaftar', $nik)
            ->get()
            ->getRowArray();

        if (!$existing) {
            $msg = 'Data anggota keluarga tidak ditemukan atau hanya dapat diubah oleh Pendaftar Utama KK.';
            return $isAjax
                ? $this->jsonFeedback(false, $msg, [], 404)
                : redirect()->to('/dashboard/keluarga')->with('error', $msg);
        }

        $rules = [
            'nama_anggota'          => 'required|min_length[3]|max_length[100]',
            'hubungan_keluarga'     => 'required|in_list[suami,istri,anak,anggota keluarga lainnya]',
            'tgl_lahir_anggota'     => 'required|valid_date[Y-m-d]',
            'jenis_kelamin_anggota' => 'required|in_list[l,p]',
            'no_telepon_anggota'    => 'permit_empty|max_length[20]',
            'kewarganegaraan'       => 'required|in_list[wni,wna]',
            'kebangsaan'            => 'required|max_length[30]',
        ];

        if (!$this->validate($rules)) {
            $err = implode(' ', $this->validator->getErrors());
            return $isAjax
                ? $this->jsonFeedback(false, $err, [], 422)
                : redirect()->to('/dashboard/keluarga')->with('error', $err);
        }

        $tglLahir = trim((string) $this->request->getPost('tgl_lahir_anggota'));
        if ($tglLahir > date('Y-m-d')) {
            $msg = 'Tanggal lahir anggota keluarga tidak boleh melebihi hari ini.';
            return $isAjax
                ? $this->jsonFeedback(false, $msg, [], 422)
                : redirect()->to('/dashboard/keluarga')->with('error', $msg);
        }

        $kewarganegaraan = strtolower(trim((string) $this->request->getPost('kewarganegaraan')));
        $kebangsaanInput = trim((string) $this->request->getPost('kebangsaan'));
        $kebangsaan      = $kewarganegaraan === 'wni' ? 'Indonesia' : ($kebangsaanInput !== '' ? $kebangsaanInput : 'Asing');
        $noTelp          = trim((string) $this->request->getPost('no_telepon_anggota'));

        $upd = [
            'nama_anggota'          => strtolower(trim((string) $this->request->getPost('nama_anggota'))),
            'hubungan_keluarga'     => strtolower(trim((string) $this->request->getPost('hubungan_keluarga'))),
            'tgl_lahir_anggota'     => $tglLahir,
            'jenis_kelamin_anggota' => strtolower(trim((string) $this->request->getPost('jenis_kelamin_anggota'))),
            'no_telepon_anggota'    => $noTelp !== '' ? $noTelp : null,
            'kewarganegaraan'       => $kewarganegaraan,
            'kebangsaan'            => $kebangsaan,
        ];

        $db->table('anggota_keluarga')
            ->where('nik_anggota', $nikAnggota)
            ->where('nik_pendaftar', $nik)
            ->update($upd);

        $msg = 'Data anggota keluarga ' . ucwords($upd['nama_anggota']) . ' berhasil diperbarui.';

        if ($isAjax) {
            return $this->jsonFeedback(true, $msg, [
                'item' => array_merge($upd, [
                    'nik_anggota'      => $nikAnggota,
                    'nama_display'     => ucwords($upd['nama_anggota']),
                    'hubungan_display' => ucwords($upd['hubungan_keluarga']),
                    'tgl_lahir_fmt'    => date('d M Y', strtotime($tglLahir)),
                ]),
            ]);
        }

        return redirect()->to('/dashboard/keluarga')->with('success', $msg);
    }

    public function delete(string $nikAnggota)
    {
        if ($res = $this->requireLogin()) {
            return $res;
        }

        $isAjax     = $this->request->isAJAX();
        $nik        = trim((string) session()->get('nik'));
        $nikAnggota = trim($nikAnggota);

        /** @var BaseConnection $db */
        $db       = Database::connect();
        $existing = $db->table('anggota_keluarga')
            ->where('nik_anggota', $nikAnggota)
            ->where('nik_pendaftar', $nik)
            ->get()
            ->getRowArray();

        if (!$existing) {
            $msg = 'Data anggota keluarga tidak ditemukan atau hanya dapat dihapus oleh Pendaftar Utama KK.';
            return $isAjax
                ? $this->jsonFeedback(false, $msg, [], 404)
                : redirect()->to('/dashboard/keluarga')->with('error', $msg);
        }

        try {
            $db->transException(true)->transStart();

            if ($db->tableExists('detail_faskes_peserta')) {
                $db->table('detail_faskes_peserta')->where('nik_peserta', $nikAnggota)->delete();
            }
            if ($db->tableExists('alamat_peserta')) {
                $db->table('alamat_peserta')->where('nik_peserta', $nikAnggota)->delete();
            }

            $db->table('anggota_keluarga')
                ->where('nik_anggota', $nikAnggota)
                ->where('nik_pendaftar', $nik)
                ->delete();

            $db->table('peserta')
                ->where('nik_peserta', $nikAnggota)
                ->where('jenis_peserta', 'anggota keluarga')
                ->delete();

            $db->transComplete();
        } catch (\Throwable $e) {
            log_message('error', 'KeluargaController::delete gagal: ' . $e->getMessage());
            $msg = 'Gagal menghapus anggota keluarga: ' . $e->getMessage();
            return $isAjax
                ? $this->jsonFeedback(false, $msg, [], 500)
                : redirect()->to('/dashboard/keluarga')->with('error', $msg);
        }

        $ctx = $this->loadOwnerContext($nik);
        $msg = 'Anggota keluarga ' . ucwords((string) ($existing['nama_anggota'] ?? '')) . ' berhasil dihapus dari daftar 1 KK.';

        if ($isAjax) {
            return $this->jsonFeedback(true, $msg, [
                'nik_anggota'       => $nikAnggota,
                'total_jiwa'        => $ctx['total_jiwa'],
                'total_tanggungan'  => $ctx['jumlah_tanggungan'],
                'total_mandiri'     => $ctx['jumlah_mandiri'],
                'jiwa_ditanggung'   => $ctx['jiwa_ditanggung'],
                'estimasi_iuran_kk' => $ctx['estimasi_iuran_kk'],
            ]);
        }

        return redirect()->to('/dashboard/keluarga')->with('success', $msg);
    }

    public function kartu(string $nikTarget)
    {
        if ($res = $this->requireLogin()) {
            return $res;
        }

        $sessionNik = trim((string) session()->get('nik'));
        $nikTarget  = trim($nikTarget);
        $ctx        = $this->loadOwnerContext($sessionNik);

        if (!$ctx['pendaftar']) {
            return redirect()->to('/dashboard/keluarga')->with('error', 'Data kepesertaan 1 KK belum ditemukan.');
        }

        /** @var BaseConnection $db */
        $db = Database::connect();

        // 1. Cek di daftar anggota tanggungan manual 1 KK
        foreach ($ctx['anggota_list'] as $ag) {
            if ((string) ($ag['nik_anggota'] ?? '') === $nikTarget) {
                $memberCardPayload = [
                    'no_kartu_bpjs'       => $ag['no_kartu_virtual'],
                    'nik_pendaftar'       => $ag['nik_anggota'],
                    'nama_pendaftar'      => $ag['nama_anggota'],
                    'tgl_lahir_pendaftar' => $ag['tgl_lahir_anggota'],
                    'kelas_rawat'         => $ctx['pendaftar']['kelas_rawat'] ?? '3',
                ];

                return view('dashboard/keluarga_kartu', [
                    'title'            => 'Kartu KIS Digital - ' . ucwords((string) $ag['nama_anggota']),
                    'anggota'          => $ag,
                    'pendaftar_utama'  => $ctx['pendaftar'],
                    'kartu_payload'    => $memberCardPayload,
                    'alamat_aktif'     => $ctx['alamat_aktif'],
                    'faskes_aktif'     => $ctx['faskes_aktif'],
                    'is_aktif'         => $ctx['is_aktif'],
                    'is_menunggak'     => $ctx['is_menunggak'],
                    'jumlah_tunggakan' => $ctx['jumlah_tunggakan'],
                    'total_tunggakan'  => $ctx['total_tunggakan'],
                ]);
            }
        }

        // 2. Cek di daftar anggota 1 KK yang mendaftar mandiri (Arah 1)
        foreach ($ctx['anggota_mandiri_list'] as $mp) {
            if ((string) ($mp['nik_pendaftar'] ?? '') === $nikTarget) {
                $mBill   = Services::billingCycle()->getParticipantBillingSummary($nikTarget);
                $mAlamat = $this->fetchAlamatAktif($db, $nikTarget) ?: $ctx['alamat_aktif'];
                $mFaskes = $this->fetchFaskesAktif($db, $nikTarget);
                if (empty($mFaskes)) {
                    $mFaskes = $ctx['faskes_aktif'];
                }

                $anggotaView = [
                    'nik_anggota'       => $mp['nik_pendaftar'],
                    'nama_anggota'      => $mp['nama_pendaftar'],
                    'hubungan_keluarga' => 'Anggota 1 KK (Daftar Mandiri)',
                ];

                $cardPayload = [
                    'no_kartu_bpjs'       => $mp['no_kartu_bpjs'],
                    'nik_pendaftar'       => $mp['nik_pendaftar'],
                    'nama_pendaftar'      => $mp['nama_pendaftar'],
                    'tgl_lahir_pendaftar' => $mp['tgl_lahir_pendaftar'],
                    'kelas_rawat'         => $mp['kelas_rawat'],
                ];

                return view('dashboard/keluarga_kartu', [
                    'title'            => 'Kartu KIS Digital - ' . ucwords((string) $mp['nama_pendaftar']),
                    'anggota'          => $anggotaView,
                    'pendaftar_utama'  => [
                        'no_kk'       => $ctx['pendaftar']['no_kk'] ?? '-',
                        'kelas_rawat' => $mp['kelas_rawat'],
                    ],
                    'kartu_payload'    => $cardPayload,
                    'alamat_aktif'     => $mAlamat,
                    'faskes_aktif'     => $mFaskes,
                    'is_aktif'         => !empty($mBill['is_aktif']),
                    'is_menunggak'     => !empty($mBill['is_menunggak']),
                    'jumlah_tunggakan' => (int) ($mBill['jumlah_tunggakan'] ?? 0),
                    'total_tunggakan'  => (int) ($mBill['total_tunggakan'] ?? 0),
                ]);
            }
        }

        // 3. Jika anggota tanggungan (Arah 2) ingin melihat kartu pendaftar utama KK-nya
        if ($ctx['is_dependent_account'] && $nikTarget === (string) ($ctx['pendaftar']['nik_pendaftar'] ?? '')) {
            return view('dashboard/keluarga_kartu', [
                'title'            => 'Kartu KIS Digital - ' . ucwords((string) ($ctx['pendaftar']['nama_pendaftar'] ?? 'Pendaftar Utama')),
                'anggota'          => [
                    'nik_anggota'       => $ctx['pendaftar']['nik_pendaftar'],
                    'nama_anggota'      => $ctx['pendaftar']['nama_pendaftar'],
                    'hubungan_keluarga' => 'Pendaftar Utama KK',
                ],
                'pendaftar_utama'  => $ctx['pendaftar'],
                'kartu_payload'    => $ctx['pendaftar'],
                'alamat_aktif'     => $ctx['alamat_aktif'],
                'faskes_aktif'     => $ctx['faskes_aktif'],
                'is_aktif'         => $ctx['is_aktif'],
                'is_menunggak'     => $ctx['is_menunggak'],
                'jumlah_tunggakan' => $ctx['jumlah_tunggakan'],
                'total_tunggakan'  => $ctx['total_tunggakan'],
            ]);
        }

        return redirect()->to('/dashboard/keluarga')->with('error', 'Kartu KIS anggota keluarga tidak ditemukan pada KK Anda.');
    }
}