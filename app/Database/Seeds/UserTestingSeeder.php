<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserTestingSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('auth')->insert([
            'pegawaiid' => 6,
            'username'  => 'Dani',
            'password'  => password_hash('123456', PASSWORD_DEFAULT),
        ]);
    }
}
