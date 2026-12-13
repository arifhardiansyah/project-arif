<?php

namespace App\Controllers;

use Config\Services;

class NotificationController extends BaseController
{
    public function feed()
    {
        $session = session();
        if ($session->get('isLoggedIn') !== true || (int) $session->get('id') <= 0) {
            return $this->response->setStatusCode(401)->setJSON([
                'ok'      => false,
                'message' => 'Sesi login diperlukan.',
            ]);
        }

        $userId = (int) $session->get('id');
        $role   = (string) ($session->get('role') ?? 'user');
        $nik    = (string) ($session->get('nik') ?? '');

        $data = Services::notification()->getFeedForUser($userId, $role, $nik, 15);

        return $this->response->setJSON([
            'ok'           => true,
            'role'         => $data['role'],
            'unread_count' => $data['unread_count'],
            'items'        => $data['items'],
            'csrf_token'   => csrf_token(),
            'csrf_hash'    => csrf_hash(),
        ]);
    }

    public function markAllRead()
    {
        $session = session();
        if ($session->get('isLoggedIn') !== true || (int) $session->get('id') <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false]);
        }

        Services::notification()->markAllAsRead(
            (int) $session->get('id'),
            (string) ($session->get('role') ?? 'user'),
            (string) ($session->get('nik') ?? '')
        );

        return $this->response->setJSON([
            'ok'         => true,
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash(),
        ]);
    }
}