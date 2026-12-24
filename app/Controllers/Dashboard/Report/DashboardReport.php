<?php

namespace App\Controllers\Dashboard\Report;

use App\Controllers\BaseController;
use App\Filters\TokenFilter;
use App\Models\Dashboard\DashboardModel;
use App\Models\Keahlian\KeahlianModel;
use App\Models\Question\QuestionModel;

class DashboardReport extends BaseController
{
    // rekap kuis dan keahlian sesuai hak akses
    public function summary()
    {
        $user           = TokenFilter::$user;
        $dashboardModel = new DashboardModel();
        $questionModel  = new QuestionModel();
        $keahlianModel  = new KeahlianModel();

        $pertanyaan = $questionModel->getPertanyaan();
        $keahlian   = $keahlianModel->getKeahlian();
        $pegawai    = $dashboardModel->getJawabanBenar($user);

        $semuaNilai      = [];
        $nilaiDepartemen = [];
        $nilaiSempurna   = 0;

        foreach ($pegawai as $row) {
            $nilai = $row['benar'] / count($pertanyaan) * 100;

            $semuaNilai[] = $nilai;
            $nilaiDepartemen[$row['departemen']][] = $nilai;

            if ($row['benar'] == count($pertanyaan)) {
                $nilaiSempurna++;
            }
        }

        $departemen = [];

        foreach ($nilaiDepartemen as $nama => $daftarNilai) {
            $departemen[] = ['name' => $nama, 'total' => $this->rataRata($daftarNilai)];
        }

        return api_response(200, 'Dashboard', [
            'jumlah_pegawai' => count($pegawai),
            'nilai_sempurna' => $nilaiSempurna,
            'rata_rata'      => $this->rataRata($semuaNilai),
            'departemen'     => $departemen,
            'pertanyaan'     => $this->isiTotal($pertanyaan, $dashboardModel->getTotalPertanyaan($user)),
            'keahlian'       => $this->isiTotal($keahlian, $dashboardModel->getTotalKeahlian($user)),
        ]);
    }

    private function rataRata(array $daftarNilai): float
    {
        if ($daftarNilai === []) {
            return 0;
        }

        return round(array_sum($daftarNilai) / count($daftarNilai), 2);
    }

    // isi total ke daftar lengkap, yang tidak ada hasilnya diisi 0
    private function isiTotal(array $daftar, array $hasil): array
    {
        $total = array_column($hasil, 'total', 'id'); // menjadi [id => total]

        foreach ($daftar as $i => $row) {
            $daftar[$i]['total'] = $total[$row['id']] ?? 0;
        }

        return $daftar;
    }
}