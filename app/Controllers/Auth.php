<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PengaturanModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {

            if (session()->get('role') == 'admin') {
                return redirect()->to('/admin/dashboard-admin-ku12');
            }

            return redirect()->to('/pendaftar/dashboard-pendaftar-ku12');
        }

        $pengaturanModel = new PengaturanModel();

        $pengaturan = $pengaturanModel->first();

        return view('auth/login', [
            'loginType' => 'pendaftar',

            'siteKey' => $pengaturan['captcha_status'] == 'Aktif'
                ? $pengaturan['captcha_site_key']
                : null,

            'captchaStatus' => $pengaturan['captcha_status']
        ]);
    }

    public function prosesLogin()
    {
        $userModel = new UserModel();

        $pengaturanModel = new PengaturanModel();

        $pengaturan = $pengaturanModel->first();

        if ($pengaturan['captcha_status'] == 'Aktif') {

            $token = $this->request->getPost('cf-turnstile-response');

            if (!$token) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Silakan isi captcha terlebih dahulu');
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

            $result = json_decode($response->getBody(), true);

            if (!$result['success']) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Captcha tidak valid');
            }
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel
            ->where('email', $email)
            ->where('role', 'pendaftar')
            ->first();

        if (!$user) {
            return redirect()->back()
                ->with('error', 'Email tidak ditemukan');
        }
        if (!password_verify($password, $user['password'])) {
            return redirect()->back()
                ->with('error', 'Password yang dimasukkan kurang tepat');
        }
        session()->set([
            'user_id' => $user['id'],
            'nama' => $user['nama'],
            'role' => $user['role'],
            'logged_in' => true
        ]);

        return redirect()->to('/pendaftar/dashboard-pendaftar-ku12');
    }

    public function loginAdmin()
    {
        if (session()->get('logged_in')) {

            if (session()->get('role') == 'admin') {
                return redirect()->to('/admin/dashboard-admin-ku12');
            }

            return redirect()->to('/pendaftar/dashboard-pendaftar-ku12');
        }

        $pengaturanModel = new PengaturanModel();

        $pengaturan = $pengaturanModel->first();

        return view('auth/login', [
            'loginType' => 'admin',

            'siteKey' => $pengaturan['captcha_status'] == 'Aktif'
                ? $pengaturan['captcha_site_key']
                : null,

            'captchaStatus' => $pengaturan['captcha_status']
        ]);
    }

    public function prosesLoginAdmin()
    {
        $userModel = new UserModel();

        $pengaturanModel = new PengaturanModel();

        $pengaturan = $pengaturanModel->first();

        if ($pengaturan['captcha_status'] == 'Aktif') {

            $token = $this->request->getPost('cf-turnstile-response');

            if (!$token) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Silakan isi captcha terlebih dahulu');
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

            $result = json_decode($response->getBody(), true);

            if (!$result['success']) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Captcha tidak valid');
            }
        }


        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');


        $user = $userModel
            ->where('email', $email)
            ->where('role', 'admin')
            ->first();



        if (!$user) {

            return redirect()->back()
                ->with('error', 'Admin tidak ditemukan');
        }


        if (!password_verify($password, $user['password'])) {

            return redirect()->back()
                ->with('error', 'Password salah');
        }


        session()->set([
            'user_id' => $user['id'],
            'nama' => $user['nama'],
            'role' => $user['role'],
            'logged_in' => true
        ]);


        return redirect()
            ->to('/admin/dashboard-admin-ku12');
    }

    public function logout()
    {
        $role = session()->get('role');
        session()->destroy();

        if ($role == 'admin') {
            return redirect()->to('/admin-login-rahasia12');
        }
        return redirect()->to('/login-magang-dulu12');
    }
}
