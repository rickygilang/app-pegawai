<?php

namespace App\Models\Auth;

use CodeIgniter\Model;

class AuthModel extends Model
{
    protected $table = 'auth';
    protected $allowedFields = ['token', 'token_expired_at'];

    // cari akun aktif berdasarkan username
    public function findByUsername(string $username): ?array
    {
        return $this->queryAkunAktif()->where('auth.username', $username)->first();
    }

    // Cari pemilik token yang masih berlaku
    public function findByToken($token)
    {
        $tokenHash = hash('sha256', $token);
        $sekarang  = date('Y-m-d H:i:s');

        return $this->queryAkunAktif()
            ->where('auth.token', $tokenHash)
            ->where('auth.token_expired_at >', $sekarang)
            ->first();
    }

    // buat token baru dan simpan
    public function createToken(int $authId): string
    {
        $token = bin2hex(random_bytes(32));

        $this->update($authId, [
            'token' => hash('sha256', $token),
            'token_expired_at' => date('Y-m-d H:i:s', strtotime('+8 hours')),
        ]);

        return $token;
    }

    // hapus token
    public function clearToken(int $authId): void
    {
        $this->update($authId, ['token' => null, 'token_expired_at' => null]);
    }

    private function queryAkunAktif(): self
    {
        return $this->select('
            auth.id,
            auth.pegawaiid,
            auth.password,
            pegawai.name,
            jabatan.name as jabatan,
            jabatan.iskepaladepartement,
            jabatan.departemenid
        ')
        ->join('pegawai', 'pegawai.id = auth.pegawaiid')
        ->join('jabatan', 'jabatan.id = pegawai.jabatanid')
        ->where('auth.active', 1)
        ->where('pegawai.active', 1);
    }
}