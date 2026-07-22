<?php

namespace App\Controllers;

use App\Models\PendaftarModel;
use App\Models\PendaftaranModel;
use App\Models\PosisiMagangModel;
use App\Models\UserModel;
use Dompdf\Dompdf;
use App\Models\PengaturanModel;

class Pendaftaran extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {

            $userId = session()->get('user_id');

            $pendaftarModel = new PendaftarModel();
            $pendaftaranModel = new PendaftaranModel();

            $pendaftar = $pendaftarModel
                ->where('user_id', $userId)
                ->first();

            if ($pendaftar) {

                $pendaftaran = $pendaftaranModel
                    ->where('pendaftar_id', $pendaftar['id'])
                    ->first();

                if ($pendaftaran) {
                    return redirect()->to('/cek-status-pendaftaran-magang-ku12');
                }
            }
        }


        $posisiModel = new PosisiMagangModel();

        $posisiMagang = $posisiModel
            ->where('status', 'Aktif')
            ->findAll();

        $pengaturanModel = new PengaturanModel();

        $pengaturan = $pengaturanModel->first();


        return view('pendaftar/pendaftaran', [

            'posisiMagang' => $posisiMagang,

            'siteKey' => $pengaturan['captcha_status'] == 'Aktif'
                ? $pengaturan['captcha_site_key']
                : null,

            'captchaStatus' => $pengaturan['captcha_status']

        ]);
    }


    public function simpan()
    {

        $pengaturanModel = new PengaturanModel();

        $pengaturan = $pengaturanModel->first();


        if ($pengaturan['captcha_status'] == 'Aktif') {

            $token = $this->request->getPost('cf-turnstile-response');

            if (!$token) {

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Silahkan isi captcha terlebih dahulu');
            }

            $response = service('curlrequest')->post(
                'https://challenges.cloudflare.com/turnstile/v0/siteverify',
                [
                    'form_params' => [
                        'secret'   => $pengaturan['captcha_secret_key'],
                        'response' => $token,
                        'remoteip' => $this->request->getIPAddress()
                    ]
                ]
            );

            $result = json_decode(
                $response->getBody(),
                true
            );

            if (!$result['success']) {

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Captcha tidak valid');
            }
        }


        $userModel = new UserModel();

        $email = $this->request->getPost('email');

        $cekEmail = $userModel
            ->where('email', $email)
            ->first();

        if ($cekEmail) {
            return redirect()->back()
                ->with('error', 'Email sudah digunakan');
        }

        $userModel->save([
            'nama' => $this->request->getPost('nama_lengkap'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role' => 'pendaftar'
        ]);

        $dataPendaftar = new PendaftarModel();

        $userId = $userModel->getInsertID();

        $pendaftar = $dataPendaftar
            ->where('user_id', $userId)
            ->first();
        if ($pendaftar) {
            $pendaftarId = $pendaftar['id'];
        } else {
            $dataPendaftar->insert([
                'user_id' => $userId,
                'nim' => $this->request->getPost('nim'),
                'nama_lengkap' => $this->request->getPost('nama_lengkap'),
                'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
                'tempat_lahir' => $this->request->getPost('tempat_lahir'),
                'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
                'prodi' => $this->request->getPost('prodi'),
                'semester' => $this->request->getPost('semester'),
                'no_hp' => $this->request->getPost('no_hp'),
                'alamat' => $this->request->getPost('alamat'),
            ]);
            $pendaftarId = $dataPendaftar->getInsertID();
        }

        $dataMagang = new PendaftaranModel();

        $pendaftaranLama = $dataMagang
            ->where('pendaftar_id', $pendaftarId)
            ->first();

        if ($pendaftaranLama) {
            return redirect()->to('/cek-status-pendaftaran-magang-ku12');
        } else {
            $dataMagang->save([
                'pendaftar_id' => $pendaftarId,
                'posisi_id' => $this->request->getPost('posisi_id'),
                'tanggal_mulai_magang' => $this->request->getPost('tanggal_mulai_magang'),
                'tanggal_selesai_magang' => $this->request->getPost('tanggal_selesai_magang'),
                'status' => 'Diproses',
            ]);
        }

        if ($pengaturan['wablas_status'] == 'Aktif') {

            $hasil = $this->kirimWhatsapp(
                $this->request->getPost('no_hp'),
                $this->request->getPost('nama_lengkap')
            );

            if (!$hasil) {
                log_message('error', 'Pengiriman WhatsApp gagal');
            }
        }

        return redirect()->to('/login-magang-dulu12')
            ->with(
                'success',
                'Pendaftaran berhasil, silakan login untuk melihat status pendaftaran.'
            );
    }

    private function kirimWhatsapp($nomor, $nama)
    {
        try {
            $nomor = preg_replace('/\D/', '', $nomor);
            $nomor = preg_replace('/^0/', '62', $nomor);

            $pengaturanModel = new PengaturanModel();
            $pengaturan = $pengaturanModel->first();

            $pesan = "
Halo $nama,

Terima kasih telah melakukan pendaftaran magang melalui Sistem Informasi Pendaftaran Magang (SIPMAG).

Data pendaftaran Anda telah berhasil kami terima dan sedang dalam proses verifikasi oleh admin.

Berikut informasi selanjutnya:
- Pastikan data yang Anda masukkan sudah benar.
- Silakan menunggu informasi hasil verifikasi dari pihak admin.
- Anda dapat memantau status pendaftaran melalui website SIPMAG.

Apabila terdapat perubahan atau informasi tambahan, pihak kami akan menghubungi Anda.

Terima kasih.

Hormat kami,
Admin SIPMAG
";

            $response = service('curlrequest')->post(
                'https://smg.wablas.com/api/send-message',
                [
                    'headers' => [
                        'Authorization' =>
                        $pengaturan['wablas_token'] . '.' .
                            $pengaturan['wablas_secret']
                    ],

                    'form_params' => [
                        'phone' => $nomor,
                        'message' => $pesan,
                    ]
                ]
            );

            $result = json_decode(
                $response->getBody(),
                true
            );

            if (
                isset($result['status']) &&
                $result['status'] == true
            ) {
                return true;
            }

            return false;
        } catch (\Throwable $e) {

            log_message(
                'error',
                'Gagal mengirim WhatsApp: ' . $e->getMessage()
            );

            return false;
        }
    }

    public function status()
    {
        $userId = session()->get('user_id');

        $pendaftarModel = new PendaftarModel();
        $pendaftaranModel = new PendaftaranModel();
        $posisiModel = new PosisiMagangModel();

        $pendaftar = $pendaftarModel
            ->where('user_id', $userId)
            ->first();

        $pendaftaran = $pendaftaranModel
            ->where('pendaftar_id', $pendaftar['id'])
            ->first();

        $posisi = $posisiModel
            ->find($pendaftaran['posisi_id']);

        return view('pendaftar/status', [
            'pendaftar' => $pendaftar,
            'pendaftaran' => $pendaftaran,
            'posisi' => $posisi
        ]);
    }

    public function downloadPdf()
    {
        $userId = session()->get('user_id');

        $pendaftarModel = new PendaftarModel();
        $pendaftaranModel = new PendaftaranModel();

        $pendaftar = $pendaftarModel
            ->where('user_id', $userId)
            ->first();

        $pendaftaran = $pendaftaranModel
            ->select('
            pendaftaran.*,
            posisi_magang.nama_posisi
        ')
            ->join(
                'posisi_magang',
                'posisi_magang.id = pendaftaran.posisi_id'
            )
            ->where('pendaftar_id', $pendaftar['id'])
            ->first();

        $html = view('pdf/pendaftaran_pdf', [
            'pendaftar' => $pendaftar,
            'pendaftaran' => $pendaftaran
        ]);

        $dompdf = new Dompdf();

        $dompdf->loadHtml($html);

        $dompdf->setPaper('A4', 'portrait');

        $dompdf->render();

        $dompdf->stream(
            'Data_Pendaftaran_Magang.pdf',
            ['Attachment' => true]
        );
    }
}
