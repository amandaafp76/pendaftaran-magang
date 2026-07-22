<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaturanModel extends Model
{
    protected $table = 'pengaturan';

    protected $allowedFields = [
        'captcha_site_key',
        'captcha_secret_key',
        'wablas_token',
        'wablas_secret',
        'captcha_status',
        'wablas_status'
    ];

    protected $useTimestamps = false;

    private $key;

    public function __construct()
    {
        parent::__construct();

        $this->key = env('encryption.key');
    }


    private function encryptData($data)
    {
        if (!$data) {
            return $data;
        }


        $iv = openssl_random_pseudo_bytes(16);


        $encrypted = openssl_encrypt(
            $data,
            'AES-256-CBC',
            $this->key,
            0,
            $iv
        );


        return base64_encode(
            $iv . $encrypted
        );
    }



    private function decryptData($data)
    {

        if (!$data) {
            return $data;
        }


        $decoded = base64_decode($data, true);


        if ($decoded === false || strlen($decoded) < 32) {

            return $data;
        }



        $iv = substr($decoded, 0, 16);


        $encrypted = substr($decoded, 16);



        $result = openssl_decrypt(
            $encrypted,
            'AES-256-CBC',
            $this->key,
            0,
            $iv
        );

        if ($result === false) {

            return $data;
        }


        return $result;
    }




    public function insert($data = null, bool $returnID = true)
    {

        if ($data) {

            foreach (
                [
                    'captcha_secret_key',
                    'wablas_token',
                    'wablas_secret'

                ] as $field
            ) {

                if (isset($data[$field])) {

                    $data[$field] =
                        $this->encryptData(
                            $data[$field]
                        );
                }
            }
        }


        return parent::insert(
            $data,
            $returnID
        );
    }




    public function update($id = null, $row = null): bool
    {

        if ($row) {

            foreach (
                [
                    'captcha_secret_key',
                    'wablas_token',
                    'wablas_secret'

                ] as $field
            ) {

                if (isset($row[$field])) {

                    $row[$field] =
                        $this->encryptData(
                            $row[$field]
                        );
                }
            }
        }


        return parent::update(
            $id,
            $row
        );
    }





    public function first($id = null)
    {

        $data = parent::first($id);


        if ($data) {

            foreach (
                [
                    'captcha_secret_key',
                    'wablas_token',
                    'wablas_secret'

                ] as $field
            ) {


                if (isset($data[$field])) {


                    $decrypt =
                        $this->decryptData(
                            $data[$field]
                        );


                    if ($decrypt !== false) {

                        $data[$field] = $decrypt;
                    }
                }
            }
        }


        return $data;
    }
}
