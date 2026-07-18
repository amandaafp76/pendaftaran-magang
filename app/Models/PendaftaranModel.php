<?php

namespace App\Models;

use CodeIgniter\Model;

class PendaftaranModel extends Model
{
    protected $table = 'pendaftaran';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'pendaftar_id',
        'posisi_id',
        'tanggal_mulai_magang',
        'tanggal_selesai_magang',
        'tanggal_daftar',
        'status'
    ];

    protected $useTimestamps = true;
}
