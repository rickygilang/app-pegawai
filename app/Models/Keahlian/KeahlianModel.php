<?php

namespace App\Models\Keahlian;

use CodeIgniter\Model;

class KeahlianModel extends Model
{
    protected $table = 'keahlian';

    // keahlian aktif untuk pilihan di form
    public function getKeahlian(): array
    {
        return $this->select('id, name')
            ->where('active', 1)
            ->orderBy('id')
            ->findAll();
    }
}