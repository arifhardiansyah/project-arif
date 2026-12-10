<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if ($session->get('isLoggedIn') === true && (int) $session->get('id') > 0) {
            return null;
        }

        if (strtolower($request->getMethod()) === 'get') {
            $path = '/' . ltrim((string) $request->getUri()->getPath(), '/');
            if (str_starts_with($path, '/index.php/')) {
                $path = substr($path, strlen('/index.php'));
            }

            if (str_starts_with($path, '/dashboard')) {
                $query = (string) $request->getUri()->getQuery();
                $session->set('intended_url', $query !== '' ? ($path . '?' . $query) : $path);
            }
        }

        return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu untuk mengakses layanan peserta.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada pemrosesan tambahan
    }
}