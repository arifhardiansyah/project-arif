<?php

namespace App\Controllers;

use App\Models\UserModel;
use Config\Database;
use Config\Services;

class PaymentController extends BaseController
{
    /**
     * Membuat sesi pembayaran Midtrans Snap (POST /dashboard/iuran/checkout).
     */
    public function createSnap()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setJSON([
                'ok'      => false,
                'message' => 'Sesi login Anda telah berakhir. Silakan login kembali.',
            ]);
        }

        $userModel = new UserModel();
        $user      = $userModel->find((int) $session->get('id'));
        $nik       = (string) ($user['nik'] ?? $session->get('nik'));

        $extraMonths = (int) ($this->request->getPost('extra_months') ?? 0);
        $billing     = Services::billingCycle();
        $plan        = $billing->buildCheckoutPlan($nik, $extraMonths);

        if (empty($plan['allowed'])) {
            return $this->response->setStatusCode(422)->setJSON([
                'ok'      => false,
                'message' => (string) ($plan['message'] ?? 'Tagihan belum memenuhi syarat pembayaran.'),
            ]);
        }

        $midtrans = Services::midtrans();
        $result   = $midtrans->createSnapTransaction($plan, [
            'nama_lengkap' => (string) ($user['nama_lengkap'] ?? $session->get('nama_lengkap')),
            'email'        => (string) ($user['email'] ?? $session->get('email')),
        ]);

        if (empty($result['ok'])) {
            return $this->response->setStatusCode(500)->setJSON([
                'ok'      => false,
                'message' => (string) ($result['message'] ?? 'Gagal menghubungi layanan pembayaran.'),
            ]);
        }

        return $this->response->setJSON([
            'ok'           => true,
            'order_id'     => $result['order_id'],
            'snap_token'   => $result['snap_token'],
            'gross_amount' => $result['gross_amount'],
            'periodes'     => $result['periodes'],
            'csrf_hash'    => csrf_hash(),
        ]);
    }

    /**
     * Verifikasi langsung Server-to-Server ke Midtrans (POST /dashboard/iuran/cek-status).
     * Memastikan status langsung sinkron seketika meskipun diuji di localhost tanpa ngrok.
     */
    public function checkStatus()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'message' => 'Unauthorized']);
        }

        $nik     = (string) $session->get('nik');
        $orderId = trim((string) $this->request->getPost('order_id'));

        if ($orderId === '') {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'message' => 'Order ID wajib diisi.']);
        }

        $db = Database::connect();
        $tx = $db->table('payment_transactions')
            ->where('order_id', $orderId)
            ->where('nik_pendaftar', $nik)
            ->get()
            ->getRowArray();

        if (!$tx) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false, 'message' => 'Transaksi tidak ditemukan pada akun Anda.']);
        }

        $res = Services::midtrans()->verifyAndSyncOrder($orderId);

        if (!empty($res['is_paid'])) {
            $session->set('is_jkn_registered', ($res['member_status'] ?? '') === 'AKTIF' ? 1 : 0);
        }

        return $this->response->setJSON([
            'ok'            => !empty($res['ok']),
            'order_id'      => $orderId,
            'status'        => (string) ($res['status'] ?? 'pending'),
            'is_paid'       => !empty($res['is_paid']),
            'member_status' => (string) ($res['member_status'] ?? ''),
            'channel'       => (string) ($res['channel'] ?? ''),
            'message'       => (string) ($res['message'] ?? ''),
            'csrf_hash'     => csrf_hash(),
        ]);
    }

    /**
     * Endpoint Webhook Real-Time dari Server Midtrans (POST /api/payment/webhook).
     * Dilindungi verifikasi kriptografi SHA-512 Signature Key.
     */
    public function webhook()
    {
        $rawBody = (string) $this->request->getBody();
        $payload = json_decode($rawBody, true);

        if (!is_array($payload)) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'invalid_json']);
        }

        $midtrans = Services::midtrans();
        if (!$midtrans->verifySignature($payload)) {
            log_message('warning', 'Webhook Midtrans ditolak: signature tidak valid untuk order ' . ($payload['order_id'] ?? '-'));
            return $this->response->setStatusCode(403)->setJSON(['status' => 'invalid_signature']);
        }

        $res = $midtrans->applyGatewayNotification($payload);
        if (empty($res['ok'])) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'not_processed',
                'message' => $res['message'] ?? '',
            ]);
        }

        return $this->response->setStatusCode(200)->setJSON([
            'status'   => 'ok',
            'order_id' => $res['order_id'],
            'paid'     => !empty($res['is_paid']),
        ]);
    }
}