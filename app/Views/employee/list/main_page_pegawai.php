<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?> Daftar Pegawai <?= $this->endSection() ?>

<?=  $this->section('content') ?>
<h1 class="h4 mb-3">Daftar Pegawai</h1>

<!-- Filter -->
<form id="form-filter" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" id="search" class="form-control" placeholder="Cari nama" aria-label="Cari nama" maxlength="150">
    </div>
    <div class="col-md-3">
        <select id="gender" class="form-select" aria-label="Gender">
            <option value="">Semua gender</option>
            <option value="P">Pria</option>
            <option value="W">Wanita</option>
        </select>
    </div>
    <div class="col-md-5">
        <button class="btn btn-primary">Cari</button>
        <a href="<?= base_url('pegawai/form') ?>" class="btn btn-success">Tambah Pegawai</a>
    </div>
</form>

<!-- table, disi oleh index.js -->
<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Gender</th>
                <th>Jabatan</th>
                <th>Departemen</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="table-pegawai"></tbody>
    </table>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <span id="info-halaman"></span>
    <div>
        <button id="btn-sebelumnya" class="btn btn-outline-secondary btn-sm">Sebelumnya</button>
        <button id="btn-berikutnya" class="btn btn-outline-secondary btn-sm">Berikutnya</button>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script src="<?= asset('js/employee/report/data_pegawai/index.js') ?>"></script>
<?= $this->endSection() ?>