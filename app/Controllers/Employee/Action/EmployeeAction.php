<?php

namespace App\Controllers\Employee\Action;

use App\Controllers\BaseController;
use App\Filters\TokenFilter;
use App\Models\Employee\EmployeeModel;

class EmployeeAction extends BaseController
{
    // soft delete
    public function delete(int $id)
    {
        // handle hapus diri sendiri
        if ($id === (int) TokenFilter::$user['pegawaiid']) {
            return api_response(422, 'Anda tidak bisa menghapus data diri sendiri');
        }

        $model = new EmployeeModel();
        $berhasil = $model->softDelete($id);

        if (!$berhasil) {
            return api_response(404, 'Pegawai tidak ditemukan');
        }

        return api_response(200, 'Pegawai berhasil dihapus');
    }
}