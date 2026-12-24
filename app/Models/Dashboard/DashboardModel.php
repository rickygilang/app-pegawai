<?php

namespace App\Models\Dashboard;

use CodeIgniter\Model;

class DashboardModel extends Model
{
    protected $table = 'pegawai';

    // jumlah jawaban benar tiap pegawai
    public function getJawabanBenar(array $user): array
    {
        $this->filterAkses($user);
        $this->joinJawaban();

        return $this->select('pegawai.id, departemen.name as departemen, COUNT(kunci.questionid) as benar')
            ->join('departemen', 'departemen.id = jabatan.departemenid')
            ->groupBy('pegawai.id, departemen.name')
            ->findAll();
    }

    // jumlah pegawai yang menjawab benar tiap pertanyaan
    public function getTotalPertanyaan(array $user): array
    {
        $this->filterAkses($user);
        $this->joinJawaban();

        return $this->select('question.id, COUNT(kunci.questionid) as total')
            ->groupBy('question.id')
            ->findAll();
    }

    // jumlah pegawai tiap keahlian
    public function getTotalKeahlian(array $user): array
    {
        $this->filterAkses($user);

        // FIND_IN_SET: cari ID keahlian di dalam teks "1,3,5"
        return $this->select('keahlian.id, COUNT(pegawai.id) as total')
            ->join('keahlian', 'FIND_IN_SET(keahlian.id, pegawai.keahlian) > 0')
            ->groupBy('keahlian.id')
            ->findAll();
    }

    // Manager melihat bawahannya, selain Manager hanya melihat dirinya sendiri
    private function filterAkses(array $user): void
    {
        $this->join('jabatan', 'jabatan.id = pegawai.jabatanid');
        $this->where('pegawai.active', 1);

        if ($user['iskepaladepartement'] == 1) {
            $this->where('jabatan.departemenid', $user['departemenid']);
            $this->where('jabatan.iskepaladepartement', 0);
        } else {
            $this->where('pegawai.id', $user['pegawaiid']);
        }
    }

    // gabungkan jawaban pegawai dengan kunci jawabannya
    private function joinJawaban(): void
    {
        // satu baris per pertanyaan, misalnya pertanyaan 2 kuncinya "5,6,8"
        // CAST AS BINARY: supaya teksnya dibandingkan persis dan tidak bentrok collation
        $kunci = '(SELECT questionid, CAST(GROUP_CONCAT(id ORDER BY id) AS BINARY) AS jawaban
            FROM answer
            WHERE isanswer = 1 AND active = 1
            GROUP BY questionid) AS kunci';

        $this->join('jawaban_pegawai', 'jawaban_pegawai.pegawaiid = pegawai.id AND jawaban_pegawai.active = 1');
        $this->join('detail_jawaban_pegawai', 'detail_jawaban_pegawai.jawabanpegawaiid = jawaban_pegawai.id');
        $this->join('question', 'question.id = detail_jawaban_pegawai.questionid AND question.active = 1');
        $this->join($kunci, 'kunci.questionid = question.id AND kunci.jawaban = detail_jawaban_pegawai.answer', 'left');
    }
}