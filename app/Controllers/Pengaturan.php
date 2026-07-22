<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PengaturanModel;

class Pengaturan extends BaseController
{

    public function index()
    {
        $model = new PengaturanModel();

        $data = [
            'pengaturan' => $model->first()
        ];

        return view('admin/pengaturan', $data);
    }



    public function update()
    {
        $model = new PengaturanModel();


        $pengaturan = $model->first();


        $data = [];


        if ($this->request->getPost('captcha_site_key')) {
            $data['captcha_site_key'] =
                $this->request->getPost('captcha_site_key');
        }


        if ($this->request->getPost('captcha_secret_key')) {
            $data['captcha_secret_key'] =
                $this->request->getPost('captcha_secret_key');
        }


        if ($this->request->getPost('wablas_token')) {
            $data['wablas_token'] =
                $this->request->getPost('wablas_token');
        }


        if ($this->request->getPost('wablas_secret')) {
            $data['wablas_secret'] =
                $this->request->getPost('wablas_secret');
        }

        $data['captcha_status']
            = $this->request->getPost('captcha_status') ?? 'Aktif';

        $data['wablas_status']
            = $this->request->getPost('wablas_status') ?? 'Aktif';

        if ($pengaturan) {

            $model->update(
                $pengaturan['id'],
                $data
            );
        } else {

            $model->insert($data);
        }


        return redirect()
            ->to('/admin/pengaturan-ku12')
            ->with(
                'success',
                'Pengaturan berhasil disimpan'
            );
    }
}
