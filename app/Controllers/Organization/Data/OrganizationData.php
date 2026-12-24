<?php

namespace App\Controllers\Organization\Data;

use App\Controllers\BaseController;
use App\Filters\TokenFilter;
use App\Models\Employee\EmployeeModel;

class OrganizationData extends BaseController
{
    // struktur organisasi: Manager yang login dan bawahannya
    // public function getTree()
    // {
    //     $user = TokenFilter::$user;
    //     $model = new EmployeeModel();
    //     $rows = $model->getByDepartemen((int) $user['departemenid']);

    //     $manager    = [];
    //     $supervisor = [];
    //     $staff      = [];

    //     // kelompokkan pegawai berdasarkan jabatannya
    //     foreach ($rows as $pegawai) {
    //         if ($pegawai['id'] === $user['pegawaiid']) {
    //             $manager = $pegawai;
    //         } elseif (str_starts_with($pegawai['jabatan'], 'Supervisor')) {
    //             $supervisor[] = $pegawai;
    //         } elseif ($pegawai['iskepaladepartement'] == 0) {
    //             $staff[] = $pegawai;
    //         }
    //     }

    //     // semua staff digabung di bawah satu kotak "Tim Staff"
    //     $bawahan = $supervisor;

    //     if ($staff !== []) {
    //         $bawahan[] = [
    //             'name'       => 'Tim Staff',
    //             'jabatan'    => count($staff) . ' orang',
    //             'departemen' => $manager['departemen'],
    //             'children'   => $staff,
    //         ];
    //     }

    //     $manager['children'] = $bawahan;

    //     return api_response(200, 'Struktur organisasi', $manager);
    // }

    // struktur organisasi: Manager yang login, lalu Supervisor, lalu Staff
    public function getTree()
    {
        $user  = TokenFilter::$user;
        $model = new EmployeeModel();
        $rows  = $model->getByDepartemen((int) $user['departemenid']);

        $manager    = [];
        $supervisor = [];
        $staff      = [];

        // kelompokkan pegawai berdasarkan jabatannya
        foreach ($rows as $pegawai) {
            if ($pegawai['id'] === $user['pegawaiid']) {
                $manager[] = $pegawai;
            } elseif (str_starts_with($pegawai['jabatan'], 'Supervisor')) {
                $supervisor[] = $pegawai;
            } elseif ($pegawai['iskepaladepartement'] == 0) {
                $staff[] = $pegawai;
            }
        }

        // susun tingkatnya: Manager > Supervisor > Staff
        $tingkatStaff      = ['pegawai' => $staff];
        $tingkatSupervisor = ['pegawai' => $supervisor, 'children' => [$tingkatStaff]];
        $tingkatManager    = ['pegawai' => $manager, 'children' => [$tingkatSupervisor]];

        return api_response(200, 'Struktur organisasi', $tingkatManager);
    }
}