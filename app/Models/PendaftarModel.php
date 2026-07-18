<?php

namespace App\Models;

use CodeIgniter\Model;

class PendaftarModel extends Model
{
    protected $table = 'pendaftar';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'nim',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'prodi',
        'semester',
        'no_hp',
        'alamat'
    ];

    protected $useTimestamps = true;
}
