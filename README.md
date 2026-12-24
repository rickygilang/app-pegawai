# Aplikasi Data Pegawai

Technical test HRIS Specialist: data pegawai, struktur organisasi, dan dashboard kuis.

- **Backend:** PHP 8.2, CodeIgniter 4, MySQL
- **Frontend:** Bootstrap 5, jQuery, Chart.js, OrgChart (semua disimpan lokal, tanpa CDN)

## Cara Menjalankan

Kebutuhan: PHP 8.2 (ekstensi `intl`, `mbstring`, `mysqli`), Composer, dan MySQL.

1. Pasang library PHP dan buat file `.env`:

   ```bash
   composer install
   cp env.example .env
   ```

2. Buat database `hris_wismilak`, lalu sesuaikan username dan password MySQL di `.env`.

3. Isi database, pilih salah satu cara:

   **Cara A: Migration dan Seeder**

   ```bash
   php spark migrate
   php spark db:seed HrisSeeder
   php spark db:seed UserTestingSeeder
   ```

   **Cara B:** import `database/hris_wismilak.sql` lewat phpMyAdmin.

4. Jalankan aplikasi, lalu buka http://localhost:8080

   ```bash
   php spark serve
   ```

## Akun

Semua password: `123456`

| Username | Jabatan |
|---|---|
| Nadia | Manager HR |
| Joni | Manager IT |
| Irfan | Manager FACTORY |
| Ayu | Manager AUDIT |
| Basuki | Manager SALES |
| Agus | Manager SUPPORT |
| Bayu | Manager PRODUCTION |
| Dani | Supervisor HR (akun tambahan untuk menguji hak akses) |

## Database

| Pengaturan | Nilai |
|---|---|
| Host | `localhost` |
| Port | `3306` |
| Database | `hris_wismilak` |
| Username | `root` |
| Password | (kosong) |

## Halaman

| URL | Isi | Akses |
|---|---|---|
| `/login` | Login | Semua |
| `/dashboard` | Rekap kuis dan keahlian | Sudah login |
| `/pegawai` | Daftar, pencarian, hapus | Sudah login |
| `/pegawai/form` | Tambah pegawai, `?id=5` untuk ubah | Sudah login |
| `/pegawai/chart` | Chart gender dan departemen | Sudah login |
| `/struktur-organisasi` | Bagan Manager dan bawahannya | Manager |

## REST API

Selain login, semua endpoint wajib memakai header `Authorization: Bearer <token>`.

| Method | Endpoint | Fungsi |
|---|---|---|
| POST | `/api/login` | Login dan mendapatkan token |
| POST | `/api/logout` | Logout dan menghapus token |
| GET | `/api/pegawai` | Daftar pegawai (`search`, `gender`, `page`) |
| GET | `/api/pegawai/{id}` | Data satu pegawai |
| GET | `/api/pegawai/dropdown` | Pilihan jabatan dan keahlian |
| GET | `/api/pegawai/summary` | Data chart |
| POST | `/api/pegawai` | Tambah pegawai |
| PUT | `/api/pegawai/{id}` | Ubah pegawai |
| DELETE | `/api/pegawai/{id}` | Hapus pegawai (soft delete) |
| GET | `/api/dashboard` | Data dashboard |
| GET | `/api/organisasi` | Data struktur organisasi (Manager) |

Format respons semua endpoint:

```json
{ "status": true, "message": "...", "data": {}, "errors": {} }
```

Kode HTTP: 200 berhasil, 201 data dibuat, 400 format salah, 401 belum login, 403 tidak punya akses, 404 tidak ditemukan, 422 validasi gagal, 500 kesalahan server.

## Struktur Folder

```
app/Controllers/{Modul}/Action   login, logout, tambah, ubah, hapus
app/Controllers/{Modul}/Data     ambil data untuk form dan bagan
app/Controllers/{Modul}/Report   daftar dan rekap
app/Models                       semua query database
app/Filters                      cek login, token, dan Manager
public/assets/js                 JavaScript per halaman
public/assets/vendor             library lokal
```

## Asumsi

- Bawahan Manager adalah semua pegawai aktif di departemennya, selain Manager.
- Struktur organisasi disusun per tingkat jabatan, karena data tidak menyimpan atasan langsung tiap pegawai.
- Jawaban dianggap benar jika semua ID-nya sama persis dengan kunci. Nilai = jawaban benar / jumlah pertanyaan x 100.
- Pada dashboard, pengguna selain Manager hanya melihat datanya sendiri.
