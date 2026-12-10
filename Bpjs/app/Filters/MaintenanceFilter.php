<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class MaintenanceFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Cek status maintenance_mode di database secara aman
        $isMaintenance = false;
        try {
            $db = \Config\Database::connect();
            if ($db->tableExists('site_settings')) {
                $row = $db->table('site_settings')
                    ->where('setting_key', 'maintenance_mode')
                    ->get()
                    ->getRowArray();
                $isMaintenance = ($row && (string) ($row['setting_value'] ?? '0') === '1');
            }
        } catch (\Throwable $e) {
            return null;
        }

        if (!$isMaintenance) {
            return null;
        }

        // Ambil path URI bersih
        $path = trim($request->getUri()->getPath(), '/');
        if (str_starts_with($path, 'index.php/')) {
            $path = substr($path, strlen('index.php/'));
        }
        $path = strtolower($path);

        // Jalur yang tetap diizinkan saat Mode Maintenance aktif
        $isAllowedRoute = (
            $path === 'portal-admin/login'
            || $path === 'logout'
            || $path === 'auth/auto-logout'
            || $path === 'admin'
            || str_starts_with($path, 'admin/')
        );

        if ($isAllowedRoute) {
            return null;
        }

        // Administrator yang sedang login tetap diizinkan mengakses untuk pengujian/operasional
        $session = session();
        if ($session->get('isLoggedIn') === true && strtolower(trim((string) $session->get('role'))) === 'admin') {
            return null;
        }

        // Blokir semua pengunjung umum dan akun non-admin dengan HTTP 503
        return service('response')
            ->setStatusCode(503)
            ->setBody(view('maintenance_view'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada aksi tambahan
    }
}