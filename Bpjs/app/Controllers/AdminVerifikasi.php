<?php

namespace App\Controllers;

use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Config\Services;

class AdminVerifikasi extends BaseController
{
    protected function checkAdmin()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || strtolower((string) $session->get('role')) !== 'admin') {
            return redirect()->to('/login')->with('error', 'Akses ditolak. Khusus Administrator.');
        }
        return null;
    }

    public function index()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('read', '/admin/dashboard')) {
            return $res;
        }

        $billing = Services::billingCycle();
        $billing->syncIfNeeded();

        /** @var BaseConnection $db */
        $db = Database::connect();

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

        $cetakRows = $db->table('pencetakan_kartu c')
            ->select('c.*, ptg.nama_petugas')
            ->join('petugas ptg', 'ptg.id_petugas = c.id_petugas_pencetak', 'left')
            ->orderBy('c.tgl_cetak', 'DESC')
            ->get()
            ->getResultArray();

        $verifMap = [];
        foreach ($verifikasiRows as $v) {
            if (!isset($verifMap[$v['nik_pendaftar']])) {
                $verifMap[$v['nik_pendaftar']] = $v;
            }
        }

        $cetakMap = [];
        foreach ($cetakRows as $c) {
            if (!isset($cetakMap[$c['nik_pendaftar']])) {
                $cetakMap[$c['nik_pendaftar']] = $c;
            }
        }

        $daftar = [];
        foreach ($pendaftarRows as $row) {
            $nik                       = (string) $row['nik_pendaftar'];
            $summary                   = $billing->getParticipantBillingSummary($nik);
            $row['verifikasi']         = $verifMap[$nik] ?? null;
            $row['pembayaran']         = $summary['tagihan_prioritas'];
            $row['is_aktif']           = $summary['is_aktif'];
            $row['is_menunggak']       = $summary['is_menunggak'];
            $row['is_masa_tunggu']     = $summary['is_masa_tunggu'];
            $row['tgl_bisa_bayar']     = $summary['tgl_bisa_bayar'];
            $row['lunas_sampai_label'] = $summary['lunas_sampai_label'];
            $row['cetak']              = $cetakMap[$nik] ?? null;
            $daftar[]                  = $row;
        }

        $verifikators = $db->table('petugas')->where('peran_petugas', 'verifikator')->get()->getResultArray();
        $pencetaks    = $db->table('petugas')->where('peran_petugas', 'petugas cetak')->get()->getResultArray();

        return view('admin/verifikasi', [
            'title'        => 'Verifikasi Pendaftaran, Iuran & Cetak Kartu KIS',
            'daftar'       => $daftar,
            'verifikators' => $verifikators,
            'pencetaks'    => $pencetaks,
        ]);
    }

    public function prosesVerifikasi()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('update', '/admin/verifikasi')) {
            return $res;
        }

        $rules = [
            'nik_pendaftar'          => 'required|min_length[16]|max_length[16]',
            'id_petugas_verifikator' => 'required',
            'status_verifikasi'      => 'required|in_list[diterima,ditolak]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/admin/verifikasi')->with('error', implode(' ', $this->validator->getErrors()));
        }

        /** @var BaseConnection $db */
        $db       = Database::connect();
        $nik      = trim((string) $this->request->getPost('nik_pendaftar'));
        $status   = (string) $this->request->getPost('status_verifikasi');
        $catatan  = trim((string) $this->request->getPost('keterangan_verifikasi'));
        $tglVerif = date('Y-m-d');
        $bill     = null;

        try {
            $db->transException(true)->transStart();

            $db->table('verifikasi_pendaftaran')->insert([
                'id_verifikasi'          => 'vf' . bin2hex(random_bytes(4)),
                'nik_pendaftar'          => $nik,
                'id_petugas_verifikator' => trim((string) $this->request->getPost('id_petugas_verifikator')),
                'tgl_verifikasi'         => $tglVerif,
                'status_verifikasi'      => $status,
                'keterangan_verifikasi'  => $catatan !== '' ? $catatan : 'Berkas kepesertaan JKN valid.',
            ]);

            if ($status === 'diterima') {
                $bill = Services::billingCycle()->createInitialBill($nik, $tglVerif);
            }

            $db->transComplete();
        } catch (\Throwable $e) {
            return redirect()->to('/admin/verifikasi')->with('error', 'Gagal verifikasi: ' . $e->getMessage());
        }

        $this->recordAdminAudit(
            'VERIFIKASI_KYC',
            'verifikasi_pendaftaran',
            $nik,
            'Memverifikasi pendaftaran NIK ' . $nik . ' dengan status: ' . strtoupper($status)
        );

        // Kirim notifikasi email otomatis ke peserta
        $emailSent = Services::notification()->notifyKycResult($nik, $status, $catatan, $bill);
        $mailNote  = $emailSent ? ' Email pemberitahuan otomatis telah dikirim ke peserta.' : '';

        if ($status === 'diterima') {
            $tglBayarLbl = !empty($bill['tgl_bisa_bayar'])
                ? date('d M Y', strtotime((string) $bill['tgl_bisa_bayar']))
                : date('d M Y', strtotime('+14 days'));

            return redirect()->to('/admin/verifikasi')->with(
                'success',
                'Berkas diterima! Tagihan pertama diterbitkan sesuai masa tunggu resmi H+14 (mulai ' . $tglBayarLbl . ').' . $mailNote
            );
        }

        return redirect()->to('/admin/verifikasi')->with('success', 'Keputusan penolakan verifikasi berhasil disimpan.' . $mailNote);
    }

    public function prosesCetak()
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('create', '/admin/verifikasi')) {
            return $res;
        }

        $rules = [
            'nik_pendaftar'       => 'required|min_length[16]|max_length[16]',
            'id_petugas_pencetak' => 'required',
            'status_cetak'        => 'required|in_list[dicetak,dikirim via kurir,diterima peserta]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/admin/verifikasi')->with('error', implode(' ', $this->validator->getErrors()));
        }

        /** @var BaseConnection $db */
        $db     = Database::connect();
        $nik    = trim((string) $this->request->getPost('nik_pendaftar'));
        $status = (string) $this->request->getPost('status_cetak');

        if ($db->tableExists('pembayaran_iuran')) {
            $summary = Services::billingCycle()->getParticipantBillingSummary($nik);
            if (empty($summary['is_aktif'])) {
                return redirect()->to('/admin/verifikasi')->with('error', 'Kartu KIS fisik hanya dapat dicetak untuk peserta berstatus AKTIF tanpa tunggakan.');
            }
        }

        try {
            $db->table('pencetakan_kartu')->insert([
                'id_cetak'            => 'ct' . bin2hex(random_bytes(4)),
                'nik_pendaftar'       => $nik,
                'id_petugas_pencetak' => trim((string) $this->request->getPost('id_petugas_pencetak')),
                'tgl_cetak'           => date('Y-m-d'),
                'status_cetak'        => $status,
            ]);
        } catch (\Throwable $e) {
            return redirect()->to('/admin/verifikasi')->with('error', 'Gagal memproses cetak kartu: ' . $e->getMessage());
        }

        $emailSent = Services::notification()->notifyCardStatus($nik, $status);
        $mailNote  = $emailSent ? ' Email pembaruan status kartu dikirim ke peserta.' : '';

        return redirect()->to('/admin/verifikasi')->with('success', 'Data pencetakan kartu KIS berhasil dicatat!' . $mailNote);
    }

    public function updateStatusCetak(string $idCetak)
    {
        if ($res = $this->checkAdmin()) {
            return $res;
        }
        if ($res = $this->checkCrudPermission('update', '/admin/verifikasi')) {
            return $res;
        }

        $status = (string) $this->request->getPost('status_cetak');
        if (!in_array($status, ['dicetak', 'dikirim via kurir', 'diterima peserta'], true)) {
            return redirect()->to('/admin/verifikasi')->with('error', 'Status cetak tidak valid.');
        }

        /** @var BaseConnection $db */
        $db  = Database::connect();
        $row = $db->table('pencetakan_kartu')->where('id_cetak', $idCetak)->get()->getRowArray();

        $db->table('pencetakan_kartu')
            ->where('id_cetak', $idCetak)
            ->update(['status_cetak' => $status]);

        $mailNote = '';
        if (!empty($row['nik_pendaftar'])) {
            $emailSent = Services::notification()->notifyCardStatus((string) $row['nik_pendaftar'], $status);
            $mailNote  = $emailSent ? ' Email pemberitahuan dikirim ke peserta.' : '';
        }

        return redirect()->to('/admin/verifikasi')->with('success', 'Status pengiriman/cetak kartu berhasil diperbarui!' . $mailNote);
    }
}