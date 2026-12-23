<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class HrisSeeder extends Seeder
{
    public function run()
    {
        // departemen → jabatan → keahlian → question → answer → pegawai → auth → jawaban + detail

        $this->isi('departemen', ['id', 'name'], [
            [1, 'HR'], [2, 'IT'], [3, 'FACTORY'], [4, 'AUDIT'],
            [5, 'SALES'], [6, 'SUPPORT'], [7, 'PRODUCTION'],
        ]);

        $this->isi('jabatan', ['id', 'iskepaladepartement', 'departemenid', 'name'], [
            [1001, 1, 6, 'Manager SUPPORT'],
            [1002, 1, 1, 'Manager HR'],
            [1003, 0, 1, 'Supervisor HR'],
            [1004, 0, 1, 'Staff HR'],
            [1005, 1, 2, 'Manager IT'],
            [1006, 0, 2, 'Staff IT'],
            [1007, 1, 4, 'Manager AUDIT'],
            [1008, 0, 4, 'Supervisor AUDIT'],
            [1009, 0, 4, 'Staff AUDIT'],
            [1010, 1, 7, 'Manager PRODUCTION'],
            [1011, 1, 3, 'Manager FACTORY'],
            [1012, 0, 3, 'Supervisor FACTORY'],
            [1013, 0, 3, 'Staff FACTORY'],
            [1014, 1, 5, 'Manager SALES'],
            [1015, 0, 5, 'Supervisor SALES'],
            [1016, 0, 5, 'Staff SALES'],
            [1017, 0, 2, 'Supervisor IT'],
            [1018, 0, 7, 'Supervisor PRODUCTION'],
            [1019, 0, 6, 'Staff SUPPORT'],
            [1020, 0, 7, 'Staff PRODUCTION'],
            [1021, 0, 6, 'Supervisor SUPPORT'],
        ]);

        $this->isi('keahlian', ['id', 'name'], [
            [1, 'Excel'], [2, 'PHP'], [3, 'Mysql'], [4, 'Oracle'], [5, 'Node js'],
        ]);

        $this->isi('question', ['id', 'question'], [
            [1, 'Berapa jumlah satelit bumi'],
            [2, 'Pilih benda yang merupakan alat makan'],
            [3, 'Pilih benda yang merupakan alat tulis'],
            [4, 'Pilih benda yang merupaka bagian komputer'],
            [5, 'Pilih kendaraan transportasi darat'],
        ]);

        $this->isi('answer', ['id', 'questionid', 'text', 'isanswer'], [
            [1, 1, '2', 0], [2, 1, '3', 0],
            [3, 1, '1', 1], [4, 1, '4', 0],
            [5, 2, 'Sendok', 1], [6, 2, 'Garpu', 1],
            [7, 2, 'Keyboard', 0], [8, 2, 'Piring', 1],
            [9, 2, 'Dompet', 0], [10, 2, 'Mouse', 0],
            [11, 4, 'Sendok', 0], [12, 4, 'Garpu', 0],
            [13, 4, 'Keyboard', 1], [14, 4, 'Piring', 0],
            [15, 4, 'Dompet', 0], [16, 4, 'Mouse', 1],
            [17, 3, 'Kulkas', 0], [18, 3, 'Pensil', 1],
            [19, 3, 'Piring', 0], [20, 3, 'Penghapus', 1],
            [21, 3, 'Bolpoin', 1], [22, 5, 'Motor', 1],
            [23, 5, 'Kapal', 0], [24, 5, 'Pesawat', 0],
            [25, 5, 'Mobil', 1], [26, 5, 'Jetski', 0],
        ]);

        $this->seedPegawai();
        $this->seedAuth();
        $this->seedJawaban();
    }

    private function isi(string $tabel, array $kolom, array $baris): void
    {
        $data = [];

        foreach ($baris as $b) {
            $data[] = array_combine($kolom, $b);
        }
        
        $this->db->table($tabel)->insertBatch($data);
    }

    private function seedPegawai(): void
    {
        // [id, name, gender, jabatanid, keahlian]
        $pegawai = [
            [1, 'Agus', 'P', 1001, '1,3,5'], [2, 'Bambang', 'P', 1021, '2,1,5'],
            [3, 'Bayu', 'P', 1010, '1,4,5'], [4, 'Budi', 'P', 1019, '3,1'],
            [5, 'Basuki', 'P', 1014, '1,4'], [6, 'Dani', 'P', 1003, '1,4'],
            [7, 'Dedi', 'P', 1018, '1,3'], [8, 'Eko', 'P', 1008, '2,5,5'],
            [9, 'Faisal', 'P', 1004, '2,3'], [10, 'Guntur', 'P', 1008, '2,3'],
            [11, 'Heri', 'P', 1009, '2,3,5'], [12, 'Hendra', 'P', 1020, '5,3'],
            [13, 'Irfan', 'P', 1011, '2,3'], [14, 'Ivan', 'P', 1012, '4,2'],
            [15, 'Joko', 'P', 1015, '2,3'], [16, 'Joni', 'P', 1005, '5,3,5'],
            [17, 'Kemal', 'P', 1013, '2,4'], [18, 'Kevin', 'P', 1013, '3,1,5'],
            [19, 'Lukman', 'P', 1009, '2,4,5'], [20, 'Mochammad', 'P', 1017, '5,2,5'],
            [21, 'Panji', 'P', 1004, '2,4,5'], [22, 'Putra', 'P', 1009, '4,2,5'],
            [23, 'Rafi', 'P', 1013, '2,3,5'], [24, 'Rahmat', 'P', 1013, '5,3,5'],
            [25, 'Rian', 'P', 1016, '1,4'], [26, 'Rizal', 'P', 1016, '3,3'],
            [27, 'Rio', 'P', 1013, '2,4'], [28, 'Sandi', 'P', 1004, '5,2'],
            [29, 'Toni', 'P', 1006, '2,4'], [30, 'Surya', 'P', 1009, '1,5'],
            [31, 'Wahyu', 'P', 1004, '2,4'], [32, 'Wawan', 'P', 1016, '3,1,5'],
            [33, 'Yoga', 'P', 1009, '1,3,5'], [34, 'Yudha', 'P', 1006, '1,3,5'],
            [35, 'Zidane', 'P', 1016, '1,3,5'], [36, 'Aditya', 'P', 1006, '1,3,5'],
            [37, 'Ardi', 'P', 1004, '1,3,5'], [38, 'Doni', 'P', 1004, '2,4,5'],
            [39, 'Fahri', 'P', 1006, '2,3'], [40, 'Gilang', 'P', 1009, '1,3'],
            [41, 'Hadi', 'P', 1009, '1,4'], [42, 'Iqbal', 'P', 1006, '1,3'],
            [43, 'Joni', 'P', 1016, '2,3'], [44, 'Kevin', 'P', 1004, '2,3'],
            [45, 'Luthfi', 'P', 1006, '1,4'], [46, 'Maulana', 'P', 1006, '2,3'],
            [47, 'Prasetyo', 'P', 1016, '1,4'], [48, 'Ayu', 'W', 1007, '2,4,5'],
            [49, 'Bunga', 'W', 1008, '5,2,5'], [50, 'Citra', 'W', 1009, '5,1,5'],
            [51, 'Dewi', 'W', 1017, '2,1'], [52, 'Dinda', 'W', 1015, '2,3'],
            [53, 'Fitri', 'W', 1012, '4,4'], [54, 'Gina', 'W', 1015, '3,1'],
            [55, 'Hana', 'W', 1009, '1,4,5'], [56, 'Indah', 'W', 1013, '2,1'],
            [57, 'Irma', 'W', 1016, '1,2'], [58, 'Intan', 'W', 1013, '2,5,5'],
            [59, 'Julia', 'W', 1013, '4,2'], [60, 'Kartika', 'W', 1016, '3,1'],
            [61, 'Laras', 'W', 1009, '1,3'], [62, 'Melati', 'W', 1016, '2,4'],
            [63, 'Nabila', 'W', 1017, '3,2,5'], [64, 'Nadia', 'W', 1002, '4,1'],
            [65, 'Nia', 'W', 1009, '2,4,5'], [66, 'Permata', 'W', 1003, '1,4,5'],
            [67, 'Putri', 'W', 1016, '2,5,5'], [68, 'Ratna', 'W', 1006, '1,2,5'],
            [69, 'Santi', 'W', 1006, '3,3,5'], [70, 'Sari', 'W', 1013, '1,2,5'],
            [71, 'Sinta', 'W', 1009, '2,2,5'], [72, 'Tania', 'W', 1016, '3,5'],
            [73, 'Tiara', 'W', 1009, '4,2'], [74, 'Vivi', 'W', 1016, '5,1'],
            [75, 'Wina', 'W', 1013, '5,3'], [76, 'Yanti', 'W', 1009, '2,3'],
            [77, 'Zahra', 'W', 1016, '3,5,5'], [78, 'Adelia', 'W', 1006, '5,2,5'],
            [79, 'Aurel', 'W', 1006, '2,2'], [80, 'Bella', 'W', 1016, '3,4'],
            [81, 'Cinta', 'W', 1006, '3,4'], [82, 'Diana', 'W', 1013, '2,5'],
            [83, 'Erika', 'W', 1006, '2,5'], [84, 'Fani', 'W', 1006, '3,2,5'],
            [85, 'Gaby', 'W', 1004, '4,5,5'], [86, 'Happy', 'W', 1009, '4,4'],
            [87, 'Jessica', 'W', 1016, '3,3'], [88, 'Karina', 'W', 1006, '4,4'],
            [89, 'Lestari', 'W', 1004, '1,5,5'], [90, 'Mega', 'W', 1009, '4,3,5'],
            [91, 'Olivia', 'W', 1013, '1,3,5'], [92, 'Renata', 'W', 1009, '2,1'],
            [93, 'Salma', 'W', 1009, '1,5'], [94, 'Vina', 'W', 1016, '1,3'],
            [95, 'Yuli', 'W', 1006, '5,4'], [96, 'Zaskia', 'W', 1009, '3,2'],
        ];

        foreach ($pegawai as &$p) {
            $p[] = 'Jl mana saja ' . $p[0];
        }
        unset($p);

        $this->isi('pegawai', ['id', 'name', 'gender', 'jabatanid', 'keahlian', 'address'], $pegawai);
    }

    private function seedAuth(): void
    {
        $akun = [
            [1, 1, 'Agus'],
            [2, 3, 'Bayu'],
            [3, 5, 'Basuki'],
            [4, 13, 'Irfan'],
            [5, 16, 'Joni'],
            [6, 48, 'Ayu'],
            [7, 64, 'Nadia'],
        ];

        // password hash
        foreach ($akun as &$a) {
            $a[] = password_hash('123456', PASSWORD_DEFAULT);
        }
        unset($a);

        $this->isi('auth', ['id', 'pegawaiid', 'username', 'password'], $akun);
    }

    private function seedJawaban(): void
    {
        $pola = [
            'A' => ['3', '5,6,8', '18,20,21', '13,16', '22,25'],
            'B' => ['3', '5,6,7', '18,20,21', '13,16', '22'],
            'C' => ['4', '6,8', '18,20,21', '14,15', '22,25'],
            'D' => ['1', '5,6,8', '18,20,21', '13,16', '23,26'],
        ];

        // pegawaiid untuk jawaban_pegawai id 1-96
        $pegawaiIds = [
            52, 32, 12, 47, 11, 95, 81, 3, 63, 17, 77, 69, 83, 56, 22, 6,
            5, 51, 54, 20, 13, 92, 40, 61, 24, 58, 33, 26, 82, 19, 1, 44,
            28, 70, 53, 21, 50, 8, 86, 7, 67, 85, 59, 62, 90, 41, 43, 27,
            18, 80, 37, 16, 66, 14, 76, 78, 46, 57, 87, 64, 91, 4, 79, 55,
            88, 93, 94, 68, 42, 10, 72, 31, 2, 9, 84, 25, 34, 71, 39, 48,
            45, 89, 30, 74, 65, 15, 75, 36, 60, 29, 96, 35, 38, 23, 73, 49,
        ];

        // huruf ke-n = pola jawaban milik jawaban_pegawai id n
        $polaPegawai = 'BABBACBACABABABBADAAAABADADBABDA'
                     . 'BBABACABBABBABCABBABADABADDABAAA'
                     . 'ABABBACBABCABACAAACBABAAAACACAAA';

        $jawaban = [];
        $detail = [];

        foreach ($pegawaiIds as $i => $pegawaiId) {
            $jawabanId = $i + 1;
            $jawaban[]  = [$jawabanId, $pegawaiId];

            foreach ($pola[$polaPegawai[$i]] as $j => $answer) {
                $detail[] = [$jawabanId, $j + 1, $answer];
            }
        }

        $this->isi('jawaban_pegawai', ['id', 'pegawaiid'], $jawaban);
        $this->isi('detail_jawaban_pegawai', ['jawabanpegawaiid', 'questionid', 'answer'], $detail);
    }
}