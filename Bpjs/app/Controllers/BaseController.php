<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /**
     * Memeriksa hak akses CRUD (can_create, can_read, can_update, can_delete)
     * berdasarkan data terbaru user di database.
     */
    protected function checkCrudPermission(string $action, string $redirectTo): ?RedirectResponse
    {
        $map = [
            'create' => 'can_create',
            'read'   => 'can_read',
            'update' => 'can_update',
            'delete' => 'can_delete',
        ];

        $col = $map[$action] ?? null;
        if ($col === null) {
            return null;
        }

        $session = session();
        $userId  = (int) $session->get('id');

        if ($userId <= 0) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Akun tidak ditemukan.');
        }

        $allowed = (int) ($user[$col] ?? 1) === 1;
        $session->set($col, $allowed ? 1 : 0);

        if (!$allowed) {
            $label = strtoupper($action);
            return redirect()->to($redirectTo)->with(
                'error',
                "Akses {$label} sedang dinonaktifkan (OFF) untuk akun Anda oleh Administrator."
            );
        }

        return null;
    }

    /**
     * Mencatat aksi sensitif Administrator ke tabel audit_logs.
     */
    protected function recordAdminAudit(
        string $action,
        string $entity,
        string|int|null $entityId,
        string $detail
    ): void {
        Services::auditLog()->record(
            $action,
            $entity,
            $entityId,
            $detail,
            (string) $this->request->getIPAddress()
        );
    }
}