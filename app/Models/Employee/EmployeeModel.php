<?php

namespace App\Models\Employee;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table = 'pegawai';
    protected $allowedFields = ['name', 'gender', 'jabatanid', 'address', 'keahlian', 'active'];

    // daftar pegawai aktif, 10 data per halaman
    public function getList(string $search, string $gender, int $page): array
    {
        $this->select('
            pegawai.id,
            pegawai.name,
            pegawai.gender,
            pegawai.address,
            jabatan.name as jabatan,
            departemen.name as departemen
        ')
        ->join('jabatan', 'jabatan.id = pegawai.jabatanid')
        ->join('departemen', 'departemen.id = jabatan.departemenid')
        ->where('pegawai.active', 1);

        if ($search !== '') {
            $this->like('pegawai.name', $search);
        }

        if ($gender !== '') {
            $this->where('pegawai.gender', $gender);
        }

        $this->orderBy('pegawai.name');
        $this->orderBy('pegawai.id');

        return $this->paginate(10, 'default', $page);
    }

    // soft delete: hanya update active saja
    public function softDelete(int $id): bool
    {
        $this->where('active', 1)->update($id, ['active' => 0]);

        // 0 baris berubah = pegawai tidak ada atau sudah dihapus
        return $this->db->affectedRows() > 0;
    }

    // satu pegawai aktif, null jika tidak ada
    public function getById(int $id): ?array
    {
        return $this->select('id, name, gender, jabatanid, address, keahlian')
            ->where('active', 1)
            ->find($id);
    }
}