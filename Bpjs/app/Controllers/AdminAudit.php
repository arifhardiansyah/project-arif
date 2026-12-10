<?php

namespace App\Controllers;

use Config\Services;

class AdminAudit extends BaseController
{
    public function index()
    {
        $session = session();
        if (!$session->get('isLoggedIn') || strtolower((string) $session->get('role')) !== 'admin') {
            return redirect()->to('/login')->with('error', 'Akses ditolak. Khusus Administrator.');
        }

        $keyword      = trim((string) $this->request->getGet('q'));
        $actionFilter = strtoupper(trim((string) ($this->request->getGet('action') ?: 'SEMUA')));
        $tanggal      = trim((string) $this->request->getGet('tanggal'));
        $periode      = strtoupper(trim((string) ($this->request->getGet('periode') ?: 'SEMUA')));
        $page         = (int) ($this->request->getGet('page') ?: 1);

        if ($tanggal !== '') {
            $periode = 'SEMUA';
        }

        $result = Services::auditLog()->fetchPaginated(
            $keyword,
            $actionFilter,
            $page,
            30,
            $tanggal,
            $periode
        );

        return view('admin/audit_log', [
            'title'         => 'Audit Log Keamanan Admin',
            'has_table'     => $result['has_table'],
            'logs'          => $result['items'],
            'grouped_logs'  => $result['grouped'],
            'actions'       => $result['actions'],
            'pagination'    => $result['pagination'],
            'keyword'       => $keyword,
            'action_filter' => $actionFilter,
            'tanggal'       => $tanggal,
            'periode'       => $periode,
        ]);
    }
}