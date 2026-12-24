<?php

namespace App\Controllers\Employee\Action;

use App\Controllers\BaseController;
use App\Filters\TokenFilter;
use App\Models\Employee\EmployeeModel;
use App\Models\Keahlian\KeahlianModel;

class EmployeeAction extends BaseController
{
    // soft delete
    public function delete(int $id)
    {
        // handle hapus diri sendiri
        if ($id === (int) TokenFilter::$user['pegawaiid']) {
            return api_response(422, 'Anda tidak bisa menghapus data diri sendiri');
        }

        $model = new EmployeeModel();
        $berhasil = $model->softDelete($id);

        if (!$berhasil) {
            return api_response(404, 'Pegawai tidak ditemukan');
        }

        return api_response(200, 'Pegawai berhasil dihapus');
    }

    // tambah pegawai
    public function create()
    {
        $input  = (array) $this->request->getJSON(true);
        $errors = $this->cekInput($input);

        if ($errors !== []) {
            return api_response(422, 'Data belum benar', null, $errors);
        }

        $model = new EmployeeModel();
        $id    = $model->insert($this->siapkanData($input));

        return api_response(201, 'Pegawai berhasil ditambahkan', ['id' => $id]);
    }

    // ubah pegawai
    public function update(int $id)
    {
        $model = new EmployeeModel();

        if ($model->getById($id) === null) {
            return api_response(404, 'Pegawai tidak ditemukan');
        }

        $input  = (array) $this->request->getJSON(true);
        $errors = $this->cekInput($input);

        if ($errors !== []) {
            return api_response(422, 'Data belum benar', null, $errors);
        }

        $model->update($id, $this->siapkanData($input));

        return api_response(200, 'Pegawai berhasil diubah');
    }

    // validasi yang sama untuk tambah dan ubah
    private function cekInput(array $input): array
    {
        $rules = [
            'name' => [
                'rules'  => 'required|string|alpha_space|max_length[150]', // alpha_space: hanya huruf A–Z, a–z, dan spasi
                'errors' => [
                    'required'    => 'Nama wajib diisi',
                    'string'      => 'Nama harus berupa teks',
                    'alpha_space' => 'Nama hanya boleh huruf dan spasi',
                    'max_length'  => 'Nama maksimal 150 karakter',
                ],
            ],
            'gender' => [
                'rules'  => 'required|in_list[W,P]',
                'errors' => [
                    'required' => 'Gender wajib dipilih',
                    'in_list'  => 'Gender harus W atau P',
                ],
            ],
            'jabatanid' => [
                'rules'  => 'required|is_natural_no_zero|is_not_unique[jabatan.id,active,1]', // is_not_unique: ID harus ada di tabel jabatan dengan active = 1
                'errors' => [
                    'required'           => 'Jabatan wajib dipilih',
                    'is_natural_no_zero' => 'Jabatan tidak valid',
                    'is_not_unique'      => 'Jabatan tidak terdaftar',
                ],
            ],
            'address' => [
                'rules'  => 'required|string|max_length[200]',
                'errors' => [
                    'required'   => 'Alamat wajib diisi',
                    'string'     => 'Alamat harus berupa teks',
                    'max_length' => 'Alamat maksimal 200 karakter',
                ],
            ],
            'keahlian' => [
                'rules'  => 'required|string',
                'errors' => [
                    'required' => 'Pilih minimal satu keahlian',
                    'string'   => 'Keahlian tidak valid',
                ],
            ],
        ];

        $this->validateData($input, $rules);
        $errors = $this->validator->getErrors();

        // keahlian berisi beberapa ID, misalnya "1,3,5", jadi dicek satu per satu
        if (! isset($errors['keahlian'])) {
            $model     = new KeahlianModel();
            $terdaftar = array_column($model->getKeahlian(), 'id');

            foreach (explode(',', $input['keahlian']) as $keahlianId) {
                if (! in_array($keahlianId, $terdaftar, true)) {
                    $errors['keahlian'] = 'Keahlian tidak terdaftar';
                }
            }
        }

        return $errors;
    }

    // hanya ambil field yang boleh disimpan
    private function siapkanData(array $input): array
    {
        $keahlian = array_unique(explode(',', $input['keahlian'])); // buang ID yang dobel

        return [
            'name'      => trim($input['name']),
            'gender'    => $input['gender'],
            'jabatanid' => $input['jabatanid'],
            'address'   => trim($input['address']),
            'keahlian'  => implode(',', $keahlian),
        ];
    }
}