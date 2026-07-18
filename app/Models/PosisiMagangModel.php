<?php

namespace App\Models;

use CodeIgniter\Model;

class PosisiMagangModel extends Model
{
    protected $table = 'posisi_magang';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama_posisi',
        'status'
    ];

    protected $useTimestamps = true;
}
