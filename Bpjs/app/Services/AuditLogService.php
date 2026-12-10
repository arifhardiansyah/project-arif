<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class AuditLogService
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

    /**
     * Mencatat aksi sensitif ke tabel audit_logs.
     * Jangan pernah memasukkan password, OTP, atau token rahasia ke dalam $detail.
     */
    public function record(
        string $action,
        string $entity,
        string|int|null $entityId,
        string $detail,
        string $ipAddress = ''
    ): bool {
        try {
            $db = $this->db();
            if (!$db->tableExists('audit_logs')) {
                return false;
            }

            $session = session();

            $db->table('audit_logs')->insert([
                'user_id'    => (int) ($session->get('id') ?? 0),
                'actor_name' => (string) ($session->get('nama_lengkap') ?? 'Administrator'),
                'actor_role' => strtolower((string) ($session->get('role') ?? 'admin')),
                'action'     => strtoupper(trim($action)),
                'entity'     => strtolower(trim($entity)),
                'entity_id'  => $entityId !== null && $entityId !== '' ? (string) $entityId : null,
                'detail'     => mb_strimwidth(trim($detail), 0, 250, '...'),
                'ip_address' => $ipAddress !== '' ? $ipAddress : null,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            return true;
        } catch (\Throwable $e) {
            log_message('error', 'AuditLogService::record gagal: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Mengambil daftar log audit dengan filter pencarian, aksi, tanggal/periode,
     * pengelompokan per hari, dan pagination.
     *
     * @return array{
     *     has_table: bool,
     *     items: array<int, array<string, mixed>>,
     *     grouped: array<string, array<int, array<string, mixed>>>,
     *     actions: array<int, string>,
     *     pagination: array<string, int>
     * }
     */
    public function fetchPaginated(
        string $keyword = '',
        string $actionFilter = 'SEMUA',
        int $page = 1,
        int $perPage = 25,
        string $tanggal = '',
        string $periode = 'SEMUA'
    ): array {
        $db = $this->db();

        if (!$db->tableExists('audit_logs')) {
            return [
                'has_table'  => false,
                'items'      => [],
                'grouped'    => [],
                'actions'    => [],
                'pagination' => [
                    'current_page' => 1,
                    'per_page'     => $perPage,
                    'total_items'  => 0,
                    'total_pages'  => 1,
                    'from'         => 0,
                    'to'           => 0,
                ],
            ];
        }

        $actionRows = $db->table('audit_logs')
            ->select('action')
            ->distinct()
            ->orderBy('action', 'ASC')
            ->get()
            ->getResultArray();
        $actions = array_values(array_filter(array_map(
            static fn (array $r): string => (string) ($r['action'] ?? ''),
            $actionRows
        )));

        $builder = $db->table('audit_logs');

        $actionFilter = strtoupper(trim($actionFilter));
        if ($actionFilter !== '' && $actionFilter !== 'SEMUA') {
            $builder->where('action', $actionFilter);
        }

        // Filter tanggal spesifik (format YYYY-MM-DD) atau periode cepat
        $tanggal = trim($tanggal);
        $periode = strtoupper(trim($periode));

        if ($tanggal !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            $builder->where('created_at >=', $tanggal . ' 00:00:00')
                    ->where('created_at <=', $tanggal . ' 23:59:59');
        } elseif ($periode === 'HARI_INI') {
            $today = date('Y-m-d');
            $builder->where('created_at >=', $today . ' 00:00:00')
                    ->where('created_at <=', $today . ' 23:59:59');
        } elseif ($periode === 'KEMARIN') {
            $yesterday = date('Y-m-d', strtotime('-1 day'));
            $builder->where('created_at >=', $yesterday . ' 00:00:00')
                    ->where('created_at <=', $yesterday . ' 23:59:59');
        } elseif ($periode === '7_HARI') {
            $start = date('Y-m-d', strtotime('-6 days')) . ' 00:00:00';
            $builder->where('created_at >=', $start);
        } elseif ($periode === '30_HARI') {
            $start = date('Y-m-d', strtotime('-29 days')) . ' 00:00:00';
            $builder->where('created_at >=', $start);
        }

        $keyword = trim($keyword);
        if ($keyword !== '') {
            $builder->groupStart()
                ->like('actor_name', $keyword)
                ->orLike('action', $keyword)
                ->orLike('entity', $keyword)
                ->orLike('entity_id', $keyword)
                ->orLike('detail', $keyword)
                ->orLike('ip_address', $keyword)
                ->groupEnd();
        }

        $totalItems = (int) $builder->countAllResults(false);
        $perPage    = max(1, $perPage);
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $page       = min(max(1, $page), $totalPages);
        $offset     = ($page - 1) * $perPage;

        $items = $builder
            ->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->limit($perPage, $offset)
            ->get()
            ->getResultArray();

        // Kelompokkan otomatis per hari (YYYY-MM-DD)
        $grouped = [];
        foreach ($items as $row) {
            $dayKey = !empty($row['created_at'])
                ? date('Y-m-d', strtotime((string) $row['created_at']))
                : 'Tanpa Tanggal';
            $grouped[$dayKey][] = $row;
        }

        return [
            'has_table'  => true,
            'items'      => $items,
            'grouped'    => $grouped,
            'actions'    => $actions,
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
}