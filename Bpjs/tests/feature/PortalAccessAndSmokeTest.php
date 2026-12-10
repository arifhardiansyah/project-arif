<?php

namespace Tests\Feature;

use App\Filters\AuthFilter;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Filters;

final class PortalAccessAndSmokeTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testSmokeHalamanLoginDanPortalAdminTersediaDenganHeaderKeamanan(): void
    {
        foreach (['/login', '/register', '/portal-admin/login'] as $url) {
            $result = $this->get($url);
            $result->assertOK();

            $response = $result->response();
            $this->assertTrue(
                $response->hasHeader('X-Content-Type-Options'),
                "Header X-Content-Type-Options harus ada pada {$url}."
            );
            $this->assertTrue(
                $response->hasHeader('X-Frame-Options'),
                "Header X-Frame-Options harus ada pada {$url}."
            );
        }
    }

    public function testEndpointCaptchaMengembalikanSvgDanMenyimpanSesi(): void
    {
        $result = $this->get('/captcha');

        $result->assertOK();
        $this->assertStringContainsString('image/svg+xml', $result->response()->getHeaderLine('Content-Type'));
        $this->assertStringContainsString('<svg', (string) $result->response()->getBody());
        $this->assertSame(6, strlen((string) session()->get('captcha_code')));
    }

    public function testGuestDitolakDiHalamanTerproteksiDanMenyimpanIntendedUrl(): void
    {
        $filters = new Filters();
        $this->assertSame(AuthFilter::class, $filters->aliases['auth'] ?? null);

        foreach (['/dashboard', '/petugas/dashboard', '/admin/dashboard'] as $protectedUrl) {
            $result = $this->get($protectedUrl);
            $result->assertRedirect();
        }

        $resIuran = $this->get('/dashboard/iuran');
        $resIuran->assertRedirect();
        $this->assertSame('/dashboard/iuran', session()->get('intended_url'));
    }

    public function testRbacUserBiasaDitolakDiAdminDanPetugas(): void
    {
        $userSession = [
            'isLoggedIn' => true,
            'id'         => 999,
            'role'       => 'user',
            'can_read'   => 1,
        ];

        $resAdmin = $this->withSession($userSession)->get('/admin/dashboard');
        $resAdmin->assertRedirect();

        $resPetugas = $this->withSession($userSession)->get('/petugas/dashboard');
        $resPetugas->assertRedirect();
    }

    public function testRbacPetugasDitolakDiPanelAdmin(): void
    {
        $petugasSession = [
            'isLoggedIn' => true,
            'id'         => 888,
            'role'       => 'petugas',
            'can_read'   => 1,
        ];

        $resAdmin = $this->withSession($petugasSession)->get('/admin/dashboard');
        $resAdmin->assertRedirect();
    }

    public function testAksesGetKeRuteHapusAdminDitolak(): void
    {
        $adminSession = [
            'isLoggedIn' => true,
            'id'         => 1,
            'role'       => 'admin',
            'can_read'   => 1,
            'can_delete' => 1,
        ];

        $this->expectException(PageNotFoundException::class);

        $this->withSession($adminSession)->get('/admin/peserta/delete/1');
    }

    public function testFileDatabaseMigrationsTersedia(): void
    {
        $migrationDir = APPPATH . 'Database' . DIRECTORY_SEPARATOR . 'Migrations' . DIRECTORY_SEPARATOR;

        $expectedFiles = [
            '2026-12-07-000001_CreateCoreUsersAndSettingsTables.php',
            '2026-12-07-000002_CreateOperationalJknTables.php',
            '2026-12-07-000003_CreatePublicPortalAndServiceTables.php',
        ];

        foreach ($expectedFiles as $file) {
            $this->assertFileExists($migrationDir . $file);
        }
    }
}