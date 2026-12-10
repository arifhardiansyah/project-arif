<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;
use Config\Filters;
use Config\Services;

final class SecurityConfigTest extends CIUnitTestCase
{
    public function testFilterGlobalKeamananAktif(): void
    {
        $filters = new Filters();

        $before = $filters->globals['before'] ?? [];
        $after  = $filters->globals['after'] ?? [];

        $this->assertTrue(
            in_array('csrf', $before, true) || array_key_exists('csrf', $before),
            'Filter CSRF wajib aktif secara global pada $globals[before].'
        );
        $this->assertTrue(
            in_array('maintenance', $before, true) || array_key_exists('maintenance', $before),
            'MaintenanceFilter wajib aktif secara global pada $globals[before].'
        );
        $this->assertTrue(
            in_array('secureheaders', $after, true) || array_key_exists('secureheaders', $after),
            'Filter secureheaders wajib aktif pada $globals[after].'
        );
    }

    public function testUploadsHtaccessMemblokirEksekusiPhp(): void
    {
        $htaccessPath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . '.htaccess';

        $this->assertFileExists($htaccessPath, 'File public/uploads/.htaccess wajib ada.');

        $isi = (string) file_get_contents($htaccessPath);
        $this->assertStringContainsString('php', strtolower($isi));
        $this->assertStringContainsString('-Indexes', $isi);
    }

    public function testRuteHapusDanToggleCrudWajibPostBukanGet(): void
    {
        $routes = Services::routes(false);
        $routes->loadRoutes();

        $getRoutes = array_values(array_unique(array_map(
            static fn (string $p): string => ltrim($p, '/'),
            array_merge(
                array_keys($routes->getRoutes('GET')),
                array_keys($routes->getRoutes('get'))
            )
        )));

        $postRoutes = array_values(array_unique(array_map(
            static fn (string $p): string => ltrim($p, '/'),
            array_merge(
                array_keys($routes->getRoutes('POST')),
                array_keys($routes->getRoutes('post'))
            )
        )));

        $this->assertNotEmpty($postRoutes, 'Daftar rute POST gagal dimuat dari app/Config/Routes.php.');

        $sensitivePrefixes = [
            'admin/user/toggle-crud/',
            'admin/peserta/delete/',
            'admin/faskes/delete/',
            'admin/berita/delete/',
            'admin/pengaduan/delete/',
            'admin/informasi/regulasi/delete/',
            'admin/informasi/faq/delete/',
        ];

        foreach ($sensitivePrefixes as $prefix) {
            $foundInGet = array_filter(
                $getRoutes,
                static fn (string $pattern): bool => str_starts_with($pattern, $prefix)
            );
            $foundInPost = array_filter(
                $postRoutes,
                static fn (string $pattern): bool => str_starts_with($pattern, $prefix)
            );

            $this->assertEmpty($foundInGet, "Rute sensitif {$prefix} tidak boleh memakai metode GET.");
            $this->assertNotEmpty($foundInPost, "Rute sensitif {$prefix} harus terdaftar pada metode POST.");
        }
    }
}