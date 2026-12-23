<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHrisTables extends Migration
{
    public function up()
    {
        // Kolom yang bentuknya sama di beberapa tabel
        $id     = ['type' => 'INT', 'auto_increment' => true, 'comment' => 'Primary Key'];
        $active = ['type' => 'INT', 'default' => 1, 'comment' => '1: Active, 0: Non Active'];
        // Khusus question & answer: non aktif = 2
        $aktif  = ['type' => 'INT', 'default' => 1, 'comment' => '1: Aktif, 2: Non Aktif'];

        // 1. departemen
        $this->forge->addField([
            'id'     => $id,
            'name'   => ['type' => 'VARCHAR', 'constraint' => 100, 'comment' => 'Nama departemen'],
            'active' => $active,
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('departemen');

        // 2. jabatan
        $this->forge->addField([
            'id'                  => $id,
            'iskepaladepartement' => ['type' => 'INT', 'default' => 0, 'comment' => '1: Manager/Kepala Dept, 0: Non-Manager'],
            'departemenid'        => ['type' => 'INT', 'comment' => 'Foreign Key -> departemen.id'],
            'name'                => ['type' => 'VARCHAR', 'constraint' => 100, 'comment' => 'Nama jabatan'],
            'active'              => $active,
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('departemenid', 'departemen', 'id');
        $this->forge->createTable('jabatan');

        // 3. keahlian
        $this->forge->addField([
            'id'     => $id,
            'name'   => ['type' => 'VARCHAR', 'constraint' => 100, 'comment' => 'Nama keahlian'],
            'active' => $active,
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('keahlian');

        // 4. pegawai
        $this->forge->addField([
            'id'        => $id,
            'name'      => ['type' => 'VARCHAR', 'constraint' => 150, 'comment' => 'Hanya Text (Contoh: Budi)'],
            'gender'    => ['type' => 'VARCHAR', 'constraint' => 1, 'comment' => 'W: Wanita, P: Pria'],
            'jabatanid' => ['type' => 'INT', 'comment' => 'Foreign Key -> jabatan.id'],
            'address'   => ['type' => 'VARCHAR', 'constraint' => 200, 'comment' => 'Maksimal 200 karakter'],
            'keahlian'  => ['type' => 'VARCHAR', 'constraint' => 100, 'comment' => 'ID terdaftar di keahlian, dipisah koma (Contoh: 1,2,3,5)'],
            'active'    => ['type' => 'INT', 'default' => 1, 'comment' => '1: Active, 0: Non Active (Delete -> update jadi 0)'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['jabatanid', 'active']); // filter & chart per departemen
        $this->forge->addKey(['active', 'name']);      // daftar pegawai urut nama
        $this->forge->addKey(['active', 'gender']);    // chart per gender
        $this->forge->addForeignKey('jabatanid', 'jabatan', 'id');
        $this->forge->createTable('pegawai');

        // 5. auth
        $this->forge->addField([
            'id'               => $id,
            'pegawaiid'        => ['type' => 'INT', 'comment' => 'Foreign Key -> pegawai.id'],
            'password'         => ['type' => 'VARCHAR', 'constraint' => 255, 'comment' => 'Password yang sudah di-hash'],
            'username'         => ['type' => 'VARCHAR', 'constraint' => 100, 'comment' => 'Username login'],
            'active'           => $active,
            'token'            => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true, 'comment' => 'Hash SHA-256 dari Bearer Token'],
            'token_expired_at' => ['type' => 'DATETIME', 'null' => true, 'comment' => 'Batas berlaku token'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('username');
        $this->forge->addUniqueKey('token');
        $this->forge->addForeignKey('pegawaiid', 'pegawai', 'id');
        $this->forge->createTable('auth');

        // 6. question
        $this->forge->addField([
            'id'       => $id,
            'question' => ['type' => 'VARCHAR', 'constraint' => 100, 'comment' => 'Teks pertanyaan'],
            'active'   => $aktif,
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('question');

        // 7. answer
        $this->forge->addField([
            'id'         => $id,
            'questionid' => ['type' => 'INT', 'comment' => 'Foreign Key -> question.id'],
            'text'       => ['type' => 'VARCHAR', 'constraint' => 300, 'comment' => 'Teks pilihan jawaban'],
            'isanswer'   => ['type' => 'INT', 'default' => 0, 'comment' => '1: Yes (Benar), 0: No (Salah)'],
            'active'     => $aktif,
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('questionid', 'question', 'id');
        $this->forge->createTable('answer');

        // 8. jawaban_pegawai
        $this->forge->addField([
            'id'        => $id,
            'pegawaiid' => ['type' => 'INT', 'comment' => 'Foreign Key -> pegawai.id'],
            'active'    => $active,
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['pegawaiid', 'active']);
        $this->forge->addForeignKey('pegawaiid', 'pegawai', 'id');
        $this->forge->createTable('jawaban_pegawai');

        // 9. detail_jawaban_pegawai
        $this->forge->addField([
            'id'               => $id,
            'jawabanpegawaiid' => ['type' => 'INT', 'comment' => 'Foreign Key -> jawaban_pegawai.id'],
            'questionid'       => ['type' => 'INT', 'comment' => 'Foreign Key -> question.id'],
            'answer'           => ['type' => 'VARCHAR', 'constraint' => 100, 'comment' => 'ID jawaban dari answer (dipisah koma jika >1)'],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['jawabanpegawaiid', 'questionid']); // 1 pertanyaan dijawab 1 kali
        $this->forge->addForeignKey('jawabanpegawaiid', 'jawaban_pegawai', 'id');
        $this->forge->addForeignKey('questionid', 'question', 'id');
        $this->forge->createTable('detail_jawaban_pegawai');
    }

    public function down()
    {
        // Dihapus dari tabel anak dulu supaya tidak melanggar foreign key
        $this->forge->dropTable('detail_jawaban_pegawai');
        $this->forge->dropTable('jawaban_pegawai');
        $this->forge->dropTable('answer');
        $this->forge->dropTable('question');
        $this->forge->dropTable('auth');
        $this->forge->dropTable('pegawai');
        $this->forge->dropTable('keahlian');
        $this->forge->dropTable('jabatan');
        $this->forge->dropTable('departemen');
    }
}