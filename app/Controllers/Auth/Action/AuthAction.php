<?php

namespace App\Controllers\Auth\Action;

use App\Controllers\BaseController;
use App\Filters\TokenFilter;
use App\Models\Auth\AuthModel;

class AuthAction extends BaseController
{
    public function login()
    {
        $data = (array) $this->request->getJSON(true);

        $rules = [
            'username' => [
                'rules'  => 'required|string',
                'errors' => [
                    'required' => 'Username wajib diisi',
                    'string'   => 'Username harus berupa teks',
                ],
            ],
            'password' => [
                'rules'  => 'required|string',
                'errors' => [
                    'required' => 'Password wajib diisi',
                    'string'   => 'Password harus berupa teks',
                ],
            ],
        ];

        if (! $this->validateData($data, $rules)) {
            return api_response(422, 'Data belum lengkap', null, $this->validator->getErrors());
        }

        $model = new AuthModel();
        $akun  = $model->findByUsername($data['username']);

        // pesan dibuat sama supaya orang lain tidak bisa menebak username yang terdaftar
        if ($akun === null || !password_verify($data['password'], $akun['password'])) {
            return api_response(401, 'Username atau password salah');
        }

        $token = $model->createToken((int) $akun['id']);

        session()->regenerate(true);
        session()->set([
            'token'     => $token,
            'name'      => $akun['name'],
            'jabatan'   => $akun['jabatan'],
            'isManager' => $akun['iskepaladepartement'] == 1,
        ]);

        return api_response(200, 'Login berhasil', ['token' => $token]);
    }

    public function logout()
    {
        (new AuthModel())->clearToken((int) TokenFilter::$user['id']);
        session()->destroy();

        return api_response(200, 'Logout berhasil');
    }
}