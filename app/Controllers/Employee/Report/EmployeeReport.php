<?php

namespace App\Controllers\Employee\Report;

use App\Controllers\BaseController;
use App\Models\Employee\EmployeeModel;
use App\Models\Departemen\DepartemenModel;

class EmployeeReport extends BaseController
{
    // daftar pegawai untuk tabel
    public function lists()
    {
        $filter = $this->request->getGet(); // ambil semua nilai di URL ?search=an&page=2

        $rules = [
            'search' => [
                'rules'  => 'permit_empty|string|max_length[150]', // permit_empty: boleh kosong
                'errors' => [
                    'string'     => 'Pencarian harus berupa teks',
                    'max_length' => 'Pencarian maksimal 150 karakter',
                ],
            ],
            'gender' => [
                'rules'  => 'permit_empty|in_list[W,P]',
                'errors' => ['in_list' => 'Gender harus W atau P'],
            ],
            'page' => [
                'rules'  => 'permit_empty|is_natural_no_zero', // harus angka bulat mulai dari 1
                'errors' => ['is_natural_no_zero' => 'Halaman tidak valid'],
            ],
        ];

        if (! $this->validateData($filter, $rules)) {
            return api_response(422, 'Filter tidak valid', null, $this->validator->getErrors());
        }

        $search = trim($filter['search'] ?? '');
        $gender = $filter['gender'] ?? '';
        $page = (int) ($filter['page'] ?? 1);

        $model = new EmployeeModel();
        $rows  = $model->getList($search, $gender, $page);

        return api_response(200, 'Daftar pegawai', [
            'rows'       => $rows,
            'page'       => $model->pager->getCurrentPage(),
            'total_page' => $model->pager->getPageCount(),
            'total'      => $model->pager->getTotal(),
        ]);
    }

    // rekap jumlah pegawai untuk chart
    public function summary()
    {
        $employeeModel   = new EmployeeModel();
        $departemenModel = new DepartemenModel();

        return api_response(200, 'Rekap pegawai', [
            'gender'     => $employeeModel->getJumlahGender(),
            'departemen' => $departemenModel->getJumlahPegawai(),
        ]);
    }
}