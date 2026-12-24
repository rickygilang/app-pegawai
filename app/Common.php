<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter.com/user_guide/extending/common.html
 */

use CodeIgniter\HTTP\ResponseInterface;

// Format respons JSOn yang sama untuk semua API
function api_response(int $code, string $message, $data = null, array $errors = []): ResponseInterface
{
    return service('response')->setStatusCode($code)->setJSON([
        'status'    => $code < 400,
        'message'   => $message,
        'data'      => $data,
        'errors'    => (object) $errors,
    ]);
}

// URL aset lokal + versi dari waktu file terakhir diubah .../api.js?v=1798040486
function asset(string $path): string
{
    return base_url("assets/{$path}") . '?v=' . filemtime(FCPATH . "assets/{$path}");
}
