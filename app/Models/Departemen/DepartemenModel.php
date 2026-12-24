<?php

namespace App\Models\Departemen;

use CodeIgniter\Model;

class DepartemenModel extends Model
{
    protected $table = 'departemen';

    // jumlah pegawai aktif per departemen
    public function getJumlahPegawai(): array
    {
        return $this->select('departemen.name, COUNT(pegawai.id) as jumlah')
            ->join('jabatan', 'jabatan.departemenid = departemen.id', 'left')
            ->join('pegawai', 'pegawai.jabatanid = jabatan.id AND pegawai.active = 1', 'left')
            ->where('departemen.active', 1)
            ->groupBy('departemen.id, departemen.name')
            ->orderBy('departemen.id')
            ->findAll();
    }
}