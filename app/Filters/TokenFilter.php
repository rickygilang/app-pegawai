<?php

namespace App\Filters;

use App\Models\Auth\AuthModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class TokenFilter implements FilterInterface
{
    public static ?array $user = null;

    // handle API wajib header "Authorization: Bearer <token>"
    public function before(RequestInterface $request, $arguments = null)
    {
        $header = $request->getHeaderLine('Authorization');
        $token = str_starts_with($header, 'Bearer ') ? substr($header, 7) : ''; // buang tulisan "Bearer " (7 karakter)

        self::$user = (new AuthModel())->findByToken($token);

        if (self::$user === null) {
            return api_response(401, 'Token tidak valid atau sudah berakhir');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}