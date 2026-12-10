<?php

namespace App\Models;

use CodeIgniter\Model;

class FaskesModel extends Model
{
    protected $table         = 'faskes';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['kode_faskes', 'nama_faskes', 'jenis_faskes', 'alamat', 'telepon'];
    protected $useTimestamps = false;
}