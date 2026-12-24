<?php

namespace App\Controllers\Employee\Data;

use App\Controllers\BaseController;
use App\Models\Employee\EmployeeModel;
use App\Models\Jabatan\JabatanModel;
use App\Models\Keahlian\KeahlianModel;

class EmployeeData extends BaseController
{
    // pilihan jabatan dan keahlian untuk form
    public function getDropdown()
    {
        $jabatanModel  = new JabatanModel();
        $keahlianModel = new KeahlianModel();

        return api_response(200, 'Pilihan form', [
            'jabatan'  => $jabatanModel->getJabatan(),
            'keahlian' => $keahlianModel->getKeahlian(),
        ]);
    }

    // detail pegawai
    public function getById(int $id)
    {
        $model   = new EmployeeModel();
        $pegawai = $model->getById($id);

        if ($pegawai === null) {
            return api_response(404, 'Pegawai tidak ditemukan');
        }

        return api_response(200, 'Data pegawai', $pegawai);
    }
}