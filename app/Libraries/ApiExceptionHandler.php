<?php

namespace App\Libraries;

use CodeIgniter\Debug\ExceptionHandlerInterface;
use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

// error handle, error tak terduga di /api tetap response JSON tanpa detail error
class ApiExceptionHandler implements ExceptionHandlerInterface
{
     public function handle(
        Throwable $exception,
        RequestInterface $request,
        ResponseInterface $response,
        int $statusCode,
        int $exitCode,
    ): void {
        if ($exception instanceof HTTPException) {
            // contoh: body request bukan JSON yang valid
            $code    = 400;
            $message = 'Format request tidak valid';
        } elseif ($statusCode === 404) {
            $code    = 404;
            $message = 'Endpoint tidak ditemukan';
        } else {
            $code    = 500;
            $message = 'Terjadi kesalahan pada server';
        }

        api_response($code, $message)->send();

        exit($exitCode);
    }
}