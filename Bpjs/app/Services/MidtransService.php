<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Config\Services;

class MidtransService
{
    protected string $serverKey;
    protected string $clientKey;
    protected bool $isProduction;

    public function __construct(
        protected ?BaseConnection $db = null
    ) {
        $this->serverKey    = trim((string) env('MIDTRANS_SERVER_KEY', ''));
        $this->clientKey    = trim((string) env('MIDTRANS_CLIENT_KEY', ''));
        $this->isProduction = filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN);
    }

    protected function db(): BaseConnection
    {
        if ($this->db === null) {
            $this->db = Database::connect();
        }

        return $this->db;
    }

    public function isConfigured(): bool
    {
        return $this->serverKey !== '' && $this->clientKey !== '';
    }

    public function getClientKey(): string
    {
        return $this->clientKey;
    }

    public function getSnapJsUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    protected function getSnapApiUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    protected function getCoreApiBaseUrl(): string
    {
        return $this->isProduction
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    /**
     * Menandai otomatis transaksi pending yang umurnya sudah melewati 24 jam menjadi expire.
     */
    public function expireStalePendingTransactions(?string $nik = null): int
    {
        $db = $this->db();
        if (!$db->tableExists('payment_transactions')) {
            return 0;
        }

        $cutoff  = date('Y-m-d H:i:s', time() - 86400);
        $now     = date('Y-m-d H:i:s');
        $builder = $db->table('payment_transactions')
            ->where('transaction_status', 'pending')
            ->where('created_at <=', $cutoff);

        if ($nik !== null && trim($nik) !== '') {
            $builder->where('nik_pendaftar', trim($nik));
        }

        $builder->update([
            'transaction_status' => 'expire',
            'updated_at'         => $now,
        ]);

        return (int) $db->affectedRows();
    }

    /**
     * Menyinkronkan transaksi pending milik peserta ke server Midtrans
     * agar transaksi QRIS (15 menit) / VA (24 jam) yang sudah expired langsung bersih di localhost.
     */
    public function syncPendingForParticipant(string $nik): void
    {
        $nik = trim($nik);
        if ($nik === '') {
            return;
        }

        $this->expireStalePendingTransactions($nik);

        if (ENVIRONMENT === 'testing' || !$this->isConfigured()) {
            return;
        }

        $db = $this->db();
        if (!$db->tableExists('payment_transactions')) {
            return;
        }

        $pendingRows = $db->table('payment_transactions')
            ->select('order_id')
            ->where('nik_pendaftar', $nik)
            ->where('transaction_status', 'pending')
            ->orderBy('id', 'DESC')
            ->limit(3)
            ->get()
            ->getResultArray();

        foreach ($pendingRows as $row) {
            $orderId = trim((string) ($row['order_id'] ?? ''));
            if ($orderId === '') {
                continue;
            }
            try {
                $this->verifyAndSyncOrder($orderId, 8);
            } catch (\Throwable $e) {
                log_message('warning', 'Gagal sinkron otomatis order pending ' . $orderId . ': ' . $e->getMessage());
            }
        }
    }

    public function createSnapTransaction(array $plan, array $customer): array
    {
        if (!$this->isConfigured()) {
            return [
                'ok'      => false,
                'message' => 'Kunci API Midtrans (MIDTRANS_SERVER_KEY & MIDTRANS_CLIENT_KEY) belum diisi pada file .env.',
            ];
        }

        $db = $this->db();
        if (!$db->tableExists('payment_transactions')) {
            return [
                'ok'      => false,
                'message' => 'Tabel payment_transactions belum tersedia. Jalankan php spark migrate.',
            ];
        }

        $nik         = (string) ($plan['pendaftar']['nik_pendaftar'] ?? '');
        $grossAmount = (int) ($plan['gross_amount'] ?? 0);
        $items       = $plan['items'] ?? [];
        $periodes    = $plan['periodes'] ?? [];

        if ($nik === '' || $grossAmount <= 0 || empty($items)) {
            return ['ok' => false, 'message' => 'Rincian tagihan pembayaran tidak valid.'];
        }

        // Bersihkan transaksi pending yang sudah lewat masa berlaku sebelum membuat transaksi baru
        $this->expireStalePendingTransactions($nik);

        $orderId = 'JKN-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $itemDetails = [];
        foreach ($items as $idx => $it) {
            $itemDetails[] = [
                'id'       => 'IURAN-' . str_replace('-', '', (string) $it['periode_bulan']) . '-' . ($idx + 1),
                'price'    => (int) $it['amount'],
                'quantity' => 1,
                'name'     => mb_strimwidth((string) $it['label'], 0, 50, ''),
            ];
        }

        $payload = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'item_details'        => $itemDetails,
            'customer_details'    => [
                'first_name' => mb_strimwidth((string) ($customer['nama_lengkap'] ?? 'Peserta JKN'), 0, 50, ''),
                'email'      => (string) ($customer['email'] ?? 'peserta@bpjs.local'),
                'phone'      => (string) ($plan['pendaftar']['no_hp'] ?? ''),
            ],
            'expiry'              => [
                'unit'     => 'hours',
                'duration' => 24,
            ],
        ];

        $resp = $this->httpRequest('POST', $this->getSnapApiUrl(), $payload);
        if (!$resp['ok'] || empty($resp['data']['token'])) {
            $errMsg = is_array($resp['data']['error_messages'] ?? null)
                ? implode(' ', $resp['data']['error_messages'])
                : ($resp['error'] ?: 'Gagal membuat sesi pembayaran Midtrans.');
            return ['ok' => false, 'message' => $errMsg];
        }

        $snapToken = (string) $resp['data']['token'];
        $now       = date('Y-m-d H:i:s');

        $db->table('payment_transactions')->insert([
            'order_id'           => $orderId,
            'nik_pendaftar'      => $nik,
            'periodes_json'      => json_encode($items),
            'jumlah_bulan'       => count($periodes),
            'gross_amount'       => $grossAmount,
            'snap_token'         => $snapToken,
            'transaction_status' => 'pending',
            'created_at'         => $now,
            'updated_at'         => $now,
        ]);

        return [
            'ok'           => true,
            'order_id'     => $orderId,
            'snap_token'   => $snapToken,
            'redirect_url' => (string) ($resp['data']['redirect_url'] ?? ''),
            'gross_amount' => $grossAmount,
            'periodes'     => $periodes,
        ];
    }

    public function verifySignature(array $payload): bool
    {
        if (!$this->isConfigured()) {
            return false;
        }

        $orderId     = (string) ($payload['order_id'] ?? '');
        $statusCode  = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signature   = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signature === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);
        return hash_equals($expected, $signature);
    }

    public function verifyAndSyncOrder(string $orderId, int $timeoutSeconds = 25): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'message' => 'Konfigurasi Midtrans belum lengkap.'];
        }

        $db = $this->db();
        $tx = $db->tableExists('payment_transactions')
            ? $db->table('payment_transactions')->where('order_id', $orderId)->get()->getRowArray()
            : null;

        $url  = $this->getCoreApiBaseUrl() . '/' . rawurlencode($orderId) . '/status';
        $resp = $this->httpRequest('GET', $url, null, $timeoutSeconds);

        if (!$resp['ok'] || !is_array($resp['data'])) {
            return ['ok' => false, 'message' => $resp['error'] ?: 'Gagal mengambil status transaksi dari Midtrans.'];
        }

        $data = $resp['data'];
        if (($data['status_code'] ?? '') === '404') {
            $createdTs = !empty($tx['created_at']) ? strtotime((string) $tx['created_at']) : 0;
            $isStale   = $createdTs > 0 && $createdTs <= (time() - 86400);

            if ($tx && $isStale) {
                $db->table('payment_transactions')->where('id', (int) $tx['id'])->update([
                    'transaction_status' => 'expire',
                    'updated_at'         => date('Y-m-d H:i:s'),
                ]);

                return [
                    'ok'         => true,
                    'order_id'   => $orderId,
                    'status'     => 'expire',
                    'is_paid'    => false,
                    'is_expired' => true,
                    'message'    => 'Transaksi telah kedaluwarsa dan dibersihkan dari daftar tunggu. Silakan buat pembayaran baru.',
                ];
            }

            return [
                'ok'         => true,
                'order_id'   => $orderId,
                'status'     => 'pending',
                'is_paid'    => false,
                'is_expired' => false,
                'message'    => 'Menunggu peserta memilih kanal pembayaran di jendela Midtrans.',
            ];
        }

        return $this->applyGatewayNotification($data);
    }

    public function applyGatewayNotification(array $notif): array
    {
        $db      = $this->db();
        $orderId = trim((string) ($notif['order_id'] ?? ''));

        if ($orderId === '' || !$db->tableExists('payment_transactions')) {
            return ['ok' => false, 'message' => 'Order ID tidak valid.'];
        }

        $tx = $db->table('payment_transactions')
            ->where('order_id', $orderId)
            ->get()
            ->getRowArray();

        if (!$tx) {
            return ['ok' => false, 'message' => 'Transaksi tidak ditemukan di database.'];
        }

        $wasAlreadyPaid = strtolower(trim((string) ($tx['transaction_status'] ?? ''))) === 'settlement';

        $txStatus    = strtolower(trim((string) ($notif['transaction_status'] ?? 'pending')));
        $fraudStatus = strtolower(trim((string) ($notif['fraud_status'] ?? 'accept')));
        $paymentType = (string) ($notif['payment_type'] ?? '');
        $gatewayTxId = (string) ($notif['transaction_id'] ?? '');
        $channelLbl  = $this->formatChannelLabel($notif);
        $now         = date('Y-m-d H:i:s');

        $isPaid = ($txStatus === 'settlement')
            || ($txStatus === 'capture' && $fraudStatus === 'accept');

        $isExpiredOrFailed = in_array($txStatus, ['expire', 'cancel', 'deny', 'failure'], true);

        $normalizedStatus = $isPaid
            ? 'settlement'
            : ($isExpiredOrFailed ? $txStatus : 'pending');

        $paidTime     = $now;
        $paidPeriodes = [];

        try {
            $db->transException(true)->transStart();

            $txUpdate = [
                'payment_type'           => $paymentType !== '' ? $paymentType : ($tx['payment_type'] ?? null),
                'bank_channel'           => $channelLbl !== '' ? $channelLbl : ($tx['bank_channel'] ?? null),
                'transaction_status'     => $normalizedStatus,
                'gateway_transaction_id' => $gatewayTxId !== '' ? $gatewayTxId : ($tx['gateway_transaction_id'] ?? null),
                'raw_notification'       => json_encode($notif),
                'updated_at'             => $now,
            ];

            if ($isPaid && empty($tx['paid_at'])) {
                $txUpdate['paid_at'] = !empty($notif['settlement_time'])
                    ? date('Y-m-d H:i:s', strtotime((string) $notif['settlement_time']))
                    : $now;
            }

            $db->table('payment_transactions')->where('id', (int) $tx['id'])->update($txUpdate);

            if ($isPaid) {
                $nik   = (string) $tx['nik_pendaftar'];
                $items = json_decode((string) ($tx['periodes_json'] ?? '[]'), true);
                if (!is_array($items)) {
                    $items = [];
                }

                $hasGatewayCol  = $db->fieldExists('gateway_order_id', 'pembayaran_iuran');
                $hasEligibleCol = $db->fieldExists('tgl_bisa_bayar', 'pembayaran_iuran');
                $paidTime       = $txUpdate['paid_at'] ?? ($tx['paid_at'] ?: $now);
                $metodeStr      = $channelLbl !== '' ? ('Midtrans - ' . $channelLbl) : 'Midtrans Payment Gateway';

                foreach ($items as $it) {
                    $periode        = (string) ($it['periode_bulan'] ?? date('Y-m'));
                    $paidPeriodes[] = $periode;
                    $amount         = (int) ($it['amount'] ?? 0);
                    $label          = (string) ($it['label'] ?? ('JKN-KIS • ' . $periode));
                    $existingId     = (string) ($it['existing_id'] ?? '');

                    $existingBill = null;
                    if ($existingId !== '') {
                        $existingBill = $db->table('pembayaran_iuran')
                            ->where('id_pembayaran', $existingId)
                            ->where('nik_pendaftar', $nik)
                            ->get()
                            ->getRowArray();
                    }
                    if (!$existingBill) {
                        $existingBill = $db->table('pembayaran_iuran')
                            ->where('nik_pendaftar', $nik)
                            ->where('periode_bulan', $periode)
                            ->get()
                            ->getRowArray();
                    }

                    if ($existingBill) {
                        $updBill = [
                            'status_pembayaran'     => 'lunas',
                            'metode_bayar'          => $metodeStr,
                            'tgl_bayar'             => $paidTime,
                            'tgl_konfirmasi'        => $paidTime,
                            'id_petugas_konfirmasi' => 'MIDTRANS_AUTO',
                        ];
                        if ($hasGatewayCol) {
                            $updBill['gateway_order_id'] = $orderId;
                        }
                        $db->table('pembayaran_iuran')
                            ->where('id_pembayaran', $existingBill['id_pembayaran'])
                            ->update($updBill);
                    } else {
                        $ymCompact = str_replace('-', '', $periode);
                        $insBill   = [
                            'id_pembayaran'         => 'by' . bin2hex(random_bytes(5)),
                            'nik_pendaftar'         => $nik,
                            'kode_iuran'            => 'VA-JKN-' . $ymCompact . '-' . strtoupper(bin2hex(random_bytes(3))),
                            'periode_bulan'         => $periode,
                            'jatuh_tempo'           => $periode . '-10',
                            'paket_program'         => $label,
                            'nominal_iuran'         => $amount,
                            'status_pembayaran'     => 'lunas',
                            'metode_bayar'          => $metodeStr,
                            'tgl_terbit'            => $now,
                            'tgl_bayar'             => $paidTime,
                            'tgl_konfirmasi'        => $paidTime,
                            'id_petugas_konfirmasi' => 'MIDTRANS_AUTO',
                        ];
                        if ($hasEligibleCol) {
                            $insBill['tgl_bisa_bayar'] = $periode . '-01';
                        }
                        if ($hasGatewayCol) {
                            $insBill['gateway_order_id'] = $orderId;
                        }
                        $db->table('pembayaran_iuran')->insert($insBill);
                    }
                }
            }

            $db->transComplete();
        } catch (\Throwable $e) {
            log_message('error', 'MidtransService::applyGatewayNotification gagal: ' . $e->getMessage());
            return ['ok' => false, 'message' => 'Gagal memproses pembaruan status pembayaran.'];
        }

        $memberStatus = Services::billingCycle()->syncParticipantStatus((string) $tx['nik_pendaftar']);

        if ($isPaid && !$wasAlreadyPaid) {
            try {
                Services::notification()->notifyPaymentSuccess(
                    (string) $tx['nik_pendaftar'],
                    $orderId,
                    (int) ($tx['gross_amount'] ?? 0),
                    $paidPeriodes,
                    $channelLbl,
                    $paidTime
                );
            } catch (\Throwable $e) {
                log_message('warning', 'Gagal kirim email konfirmasi lunas Midtrans: ' . $e->getMessage());
            }
        }

        $statusMessage = '';
        if ($isExpiredOrFailed) {
            $statusMessage = 'Transaksi sudah kedaluwarsa/dibatalkan di Midtrans dan otomatis dihapus dari daftar tunggu. Silakan klik Bayar via Payment Gateway untuk membuat transaksi baru.';
        }

        return [
            'ok'            => true,
            'order_id'      => $orderId,
            'status'        => $normalizedStatus,
            'is_paid'       => $isPaid,
            'is_expired'    => $isExpiredOrFailed,
            'member_status' => $memberStatus,
            'channel'       => $channelLbl,
            'message'       => $statusMessage,
        ];
    }

    protected function formatChannelLabel(array $notif): string
    {
        $type = strtolower((string) ($notif['payment_type'] ?? ''));

        if ($type === 'bank_transfer') {
            if (!empty($notif['va_numbers'][0]['bank'])) {
                return strtoupper((string) $notif['va_numbers'][0]['bank']) . ' Virtual Account';
            }
            if (!empty($notif['permata_va_number'])) {
                return 'PERMATA Virtual Account';
            }
            return 'Bank Transfer VA';
        }

        if ($type === 'echannel') {
            return 'Mandiri Bill Payment';
        }
        if ($type === 'qris') {
            $acquirer = !empty($notif['acquirer']) ? (' (' . strtoupper((string) $notif['acquirer']) . ')') : '';
            return 'QRIS' . $acquirer;
        }
        if ($type === 'gopay') {
            return 'GoPay';
        }
        if ($type === 'shopeepay') {
            return 'ShopeePay';
        }
        if ($type === 'cstore') {
            return strtoupper((string) ($notif['store'] ?? 'Gerai Retail'));
        }

        return $type !== '' ? strtoupper(str_replace('_', ' ', $type)) : 'Virtual Account / QRIS';
    }

    protected function httpRequest(string $method, string $url, ?array $body = null, int $timeoutSeconds = 25): array
    {
        if (!function_exists('curl_init')) {
            return ['ok' => false, 'data' => null, 'error' => 'Ekstensi PHP cURL belum aktif di XAMPP.'];
        }

        $ch      = curl_init($url);
        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Basic ' . base64_encode($this->serverKey . ':'),
        ];

        $opts = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_TIMEOUT        => max(5, $timeoutSeconds),
            CURLOPT_SSL_VERIFYPEER => $this->isProduction,
            CURLOPT_SSL_VERIFYHOST => $this->isProduction ? 2 : 0,
        ];

        if (strtoupper($method) === 'POST') {
            $opts[CURLOPT_POST]       = true;
            $opts[CURLOPT_POSTFIELDS] = json_encode($body ?? []);
        }

        curl_setopt_array($ch, $opts);
        $raw      = curl_exec($ch);
        $curlErr  = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($raw === false) {
            return ['ok' => false, 'data' => null, 'error' => 'Koneksi ke Midtrans gagal: ' . $curlErr];
        }

        $decoded = json_decode((string) $raw, true);
        $ok      = ($httpCode >= 200 && $httpCode < 300) || ($method === 'GET' && $httpCode === 404);

        return [
            'ok'        => $ok,
            'http_code' => $httpCode,
            'data'      => is_array($decoded) ? $decoded : null,
            'error'     => $ok ? '' : ('HTTP ' . $httpCode . ' dari Midtrans.'),
        ];
    }
}