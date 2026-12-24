<?php

namespace App\Filters;

use App\Models\Auth\AuthModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

// handle halaman belum login atau token habis kembali ke halaman login
class SessionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $token = (string) session('token');
        $user = (new AuthModel())->findByToken($token);

        if ($user === null) {
            session()->destroy();

            return redirect()->to('/login');
        }

        TokenFilter::$user = $user; // dipakai ManagerFilter
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}