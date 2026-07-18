<?php

namespace App\Controllers;

use App\Models\PosisiMagangModel;

class PosisiMagang extends BaseController
{
    public function index()
    {
        $posisiModel = new PosisiMagangModel();

        $data['posisi'] = $posisiModel->findAll();

        return view('/admin/posisi', $data);
    }
    public function tambah()
    {
        return view('admin/tambah');
    }
    public function simpan()
    {
        $posisiModel = new PosisiMagangModel();

        $posisiModel->save([
            'nama_posisi' => $this->request->getPost('nama_posisi'),
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to('/admin/pilihan-posisi-magang-ku12');
    }
    public function edit($id)
    {
        $posisiModel = new PosisiMagangModel();
        $data['posisi'] = $posisiModel->find($id);
        return view('/admin/edit', $data);
    }
    public function update($id)
    {
        $posisiModel = new PosisiMagangModel();

        $posisiModel->update($id, [
            'nama_posisi' => $this->request->getPost('nama_posisi'),
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to('/admin/pilihan-posisi-magang-ku12');
    }
    public function hapus($id)
    {
        $posisiModel = new PosisiMagangModel();

        $posisiModel->delete($id);

        return redirect()->to('/admin/pilihan-posisi-magang-ku12');
    }
}
