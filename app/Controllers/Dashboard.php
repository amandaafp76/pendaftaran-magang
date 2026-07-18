<?php

namespace App\Controllers;

use App\Models\PendaftaranModel;
use App\Models\PendaftarModel;

class Dashboard extends BaseController
{
    public function admin()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login-magang-dulu12');
        }

        if (session()->get('role') != 'admin') {
            return redirect()->to('/pendaftar/dashboard-pendaftar-ku12');
        }

        $pendaftaranModel = new PendaftaranModel();

        $data['total'] = $pendaftaranModel->countAll();

        $data['diproses'] = $pendaftaranModel
            ->where('status', 'Diproses')
            ->countAllResults();

        $data['diterima'] = $pendaftaranModel
            ->where('status', 'Diterima')
            ->countAllResults();

        $data['ditolak'] = $pendaftaranModel
            ->where('status', 'Ditolak')
            ->countAllResults();

        $data['pendaftarTerbaru'] = $pendaftaranModel
            ->select('
        pendaftaran.*,
        pendaftar.nama_lengkap,
        pendaftar.nim,
        posisi_magang.nama_posisi
    ')
            ->join('pendaftar', 'pendaftar.id = pendaftaran.pendaftar_id')
            ->join('posisi_magang', 'posisi_magang.id = pendaftaran.posisi_id')
            ->orderBy('pendaftaran.id', 'DESC')
            ->limit(5)
            ->findAll();

        return view('admin/dashboard', $data);
    }
    public function pendaftar()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login-magang-dulu12');
        }

        if (session()->get('role') != 'pendaftar') {
            return redirect()->to('/admin/dashboard-admin-ku12');
        }

        $userId = session()->get('user_id');

        $pendaftarModel = new PendaftarModel();
        $pendaftaranModel = new PendaftaranModel();

        $status = 'Belum Mendaftar';

        $pendaftar = $pendaftarModel
            ->where('user_id', $userId)
            ->first();

        if ($pendaftar) {

            $pendaftaran = $pendaftaranModel
                ->where('pendaftar_id', $pendaftar['id'])
                ->first();

            if ($pendaftaran) {
                $status = $pendaftaran['status'];
            }
        }

        return view('pendaftar/dashboard', [
            'status' => $status
        ]);
    }
}
