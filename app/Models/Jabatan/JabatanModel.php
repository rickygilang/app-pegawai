<?php

namespace App\Models\Jabatan;

use CodeIgniter\Model;

class JabatanModel extends Model
{
    protected $table = 'jabatan';

    // jabatan aktif untuk pilihan di form
    public function getJabatan(): array
    {
        return $this->select('id, name')
            ->where('active', 1)
            ->orderBy('name')
            ->findAll();
    }
}