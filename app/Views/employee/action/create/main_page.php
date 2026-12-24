<?=  $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Form Pegawai
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 id="judul" class="h4 mb-3">Tambah Pegawai</h1>

<form id="form-pegawai" class="mb-4" novalidate>
    <div class="mb-3">
        <label for="id" class="form-label">ID</label>
        <input type="text" class="form-control" id="id" placeholder="Otomatis" readonly>
    </div>

    <div class="mb-3">
        <label for="name" class="form-label">Nama</label>
        <input type="text" class="form-control" id="name" name="name">
        <div class="invalid-feedback"></div>
    </div>

    <div class="mb-3">
        <div class="mb-2">Gender</div>
        <input type="radio" class="form-check-input" id="gender-p" name="gender" value="P">
        <label class="me-3" for="gender-p">Pria</label>
        <input type="radio" class="form-check-input" id="gender-w" name="gender" value="W">
        <label for="gender-w">Wanita</label>
        <div class="invalid-feedback"></div>
    </div>

    <div class="mb-3">
        <label for="jabatanid" class="form-label">Jabatan</label>
        <select name="jabatanid" id="jabatanid" class="form-select">
            <option value="">Pilih jabatan</option>
        </select>
        <div class="invalid-feedback"></div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="address">Alamat</label>
        <input type="text" class="form-control" id="address" name="address">
        <div class="invalid-feedback"></div>
    </div>

    <div class="mb-3">
        <div class="mb-2">Keahlian</div>
        <div class="invalid-feedback" id="error-keahlian"></div>
    </div>

    <button type="submit" class="btn btn-primary" id="btn-simpan" disabled>Simpan</button>
    <a href="<?= base_url('pegawai') ?>" class="btn btn-secondary">Kembali</a>
</form>

<?= $this->include('employee/action/create/modal') ?>
<?=  $this->endSection() ?>

<?= $this->section('js') ?>
<script src="<?= asset('js/employee/action/create/index.js') ?>"></script>
<script src="<?= asset('js/employee/action/create/form.js') ?>"></script>
<?= $this->endSection() ?>