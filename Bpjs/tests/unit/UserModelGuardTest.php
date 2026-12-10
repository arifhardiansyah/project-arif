<?php

namespace Tests\Unit;

use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;

final class UserModelGuardTest extends CIUnitTestCase
{
    public function testNonAdminTidakBisaMassAssignRoleAtauCrudSaatUpdate(): void
    {
        $payload = [
            'nama_lengkap' => 'Budi Santoso',
            'foto_profil'  => 'usr_1.jpg',
            'role'         => 'admin',
            'kode_cabang'  => 'KC-JKP',
            'can_delete'   => 1,
            'is_active'    => 1,
        ];

        $hasilUser = UserModel::sanitizeUpdateDataForRole($payload, 'user', false);
        $this->assertSame('Budi Santoso', $hasilUser['nama_lengkap']);
        $this->assertSame('usr_1.jpg', $hasilUser['foto_profil']);
        $this->assertArrayNotHasKey('role', $hasilUser);
        $this->assertArrayNotHasKey('kode_cabang', $hasilUser);
        $this->assertArrayNotHasKey('can_delete', $hasilUser);
        $this->assertArrayNotHasKey('is_active', $hasilUser);

        $hasilPetugas = UserModel::sanitizeUpdateDataForRole($payload, 'petugas', false);
        $this->assertArrayNotHasKey('role', $hasilPetugas);
        $this->assertArrayNotHasKey('can_delete', $hasilPetugas);
    }

    public function testRegistrasiPublikSelaluMemaksaRoleUser(): void
    {
        $payload = [
            'nik'          => '3201234567890001',
            'nama_lengkap' => 'Pendaftar Baru',
            'role'         => 'admin',
            'kode_cabang'  => 'KC-JKP',
        ];

        $hasil = UserModel::sanitizeInsertDataForRole($payload, '', false);
        $this->assertSame('user', $hasil['role']);
        $this->assertNull($hasil['kode_cabang']);
    }

    public function testAdminDanCliDiizinkanMengubahKolomSensitif(): void
    {
        $payload = [
            'role'        => 'petugas',
            'kode_cabang' => 'KC-JYP',
            'can_delete'  => 0,
        ];

        $hasilAdmin = UserModel::sanitizeUpdateDataForRole($payload, 'admin', false);
        $this->assertSame('petugas', $hasilAdmin['role']);
        $this->assertSame('KC-JYP', $hasilAdmin['kode_cabang']);
        $this->assertSame(0, $hasilAdmin['can_delete']);

        $hasilCli = UserModel::sanitizeInsertDataForRole($payload, '', true);
        $this->assertSame('petugas', $hasilCli['role']);
    }
}