<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

// hanya Manager yang boleh lewat, dipasang setelah filter session atau token
class ManagerFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $isManager = TokenFilter::$user['iskepaladepartement'] ?? 0;

        if ($isManager == 1) {
            return;
        }

        if (url_is('api/*')) {
            return api_response(403, 'Hanya Manager yang boleh mengakses');
        }

        return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}