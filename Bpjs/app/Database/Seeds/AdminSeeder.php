<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $table = $this->db->table('users');

        // 1. Akun Admin (Login: arif atau arif.admin@bpjs.local | Password: 12345)
        $adminData = [
            'nik'               => '9999999999999999',
            'nama_lengkap'      => 'Arif',
            'email'             => 'arif.admin@bpjs.local',
            'password'          => password_hash('12345', PASSWORD_DEFAULT),
            'role'              => 'admin',
            'is_jkn_registered' => 1,
            'is_active'         => 1,
            'is_verified'       => 1,
            'email_verified_at' => date('Y-m-d H:i:s'),
            'can_create'        => 1,
            'can_read'          => 1,
            'can_update'        => 1,
            'can_delete'        => 1,
        ];

        $existingAdmin = $table->groupStart()
                               ->where('email', 'arif.admin@bpjs.local')
                               ->orWhere('nik', '9999999999999999')
                               ->orWhere('nama_lengkap', 'Arif')
                               ->groupEnd()
                               ->get()
                               ->getRowArray();

        if ($existingAdmin) {
            $this->db->table('users')->where('id', $existingAdmin['id'])->update($adminData);
        } else {
            $this->db->table('users')->insert($adminData);
        }

        // 2. Akun Petugas Administrasi (Login: petugas@bpjs.local | Password: 12345)
        $petugasData = [
            'nik'               => '8888888888888888',
            'nama_lengkap'      => 'Petugas Administrasi',
            'email'             => 'petugas@bpjs.local',
            'password'          => password_hash('12345', PASSWORD_DEFAULT),
            'role'              => 'petugas',
            'is_jkn_registered' => 1,
            'is_active'         => 1,
            'is_verified'       => 1,
            'email_verified_at' => date('Y-m-d H:i:s'),
            'can_create'        => 1,
            'can_read'          => 1,
            'can_update'        => 1,
            'can_delete'        => 1,
        ];

        $existingPetugas = $this->db->table('users')
                                    ->groupStart()
                                    ->where('email', 'petugas@bpjs.local')
                                    ->orWhere('nik', '8888888888888888')
                                    ->groupEnd()
                                    ->get()
                                    ->getRowArray();

        if ($existingPetugas) {
            $this->db->table('users')->where('id', $existingPetugas['id'])->update($petugasData);
        } else {
            $this->db->table('users')->insert($petugasData);
        }

        echo "SUKSES! Admin: arif (atau arif.admin@bpjs.local) / 12345 | Petugas: petugas@bpjs.local / 12345\n";
    }
}