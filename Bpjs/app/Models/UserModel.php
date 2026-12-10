<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    public const PRIVILEGED_FIELDS = [
        'role',
        'kode_cabang',
        'is_active',
        'is_verified',
        'email_verified_at',
        'can_create',
        'can_read',
        'can_update',
        'can_delete',
    ];

    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $protectFields = true;

    protected $allowedFields = [
        'nik',
        'nama_lengkap',
        'email',
        'foto_profil',
        'password',
        'role',
        'kode_cabang',
        'is_jkn_registered',
        'is_active',
        'is_verified',
        'email_verified_at',
        'can_create',
        'can_read',
        'can_update',
        'can_delete',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowCallbacks = true;
    protected $beforeInsert   = ['guardPrivilegedInsert'];
    protected $beforeUpdate   = ['guardPrivilegedUpdate'];

    /**
     * Memastikan pendaftar non-admin tidak dapat menyisipkan role admin/petugas atau kode_cabang.
     */
    public static function sanitizeInsertDataForRole(array $payload, string $actorRole, bool $isCli = false): array
    {
        if ($isCli || strtolower(trim($actorRole)) === 'admin') {
            return $payload;
        }

        $payload['role']        = 'user';
        $payload['kode_cabang'] = null;

        return $payload;
    }

    /**
     * Membuang seluruh kolom hak akses/sensitif bila operasi update dilakukan oleh non-admin.
     */
    public static function sanitizeUpdateDataForRole(array $payload, string $actorRole, bool $isCli = false): array
    {
        if ($isCli || strtolower(trim($actorRole)) === 'admin') {
            return $payload;
        }

        foreach (self::PRIVILEGED_FIELDS as $field) {
            unset($payload[$field]);
        }

        return $payload;
    }

    protected function guardPrivilegedInsert(array $data): array
    {
        if (!isset($data['data']) || !is_array($data['data'])) {
            return $data;
        }

        $actorRole    = (string) (session()->get('role') ?? '');
        $data['data'] = self::sanitizeInsertDataForRole($data['data'], $actorRole, is_cli());

        return $data;
    }

    protected function guardPrivilegedUpdate(array $data): array
    {
        if (!isset($data['data']) || !is_array($data['data'])) {
            return $data;
        }

        $actorRole    = (string) (session()->get('role') ?? '');
        $data['data'] = self::sanitizeUpdateDataForRole($data['data'], $actorRole, is_cli());

        return $data;
    }
}