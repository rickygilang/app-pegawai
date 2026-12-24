<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="h4">Dashboard</h1>

<?php if (session('isManager')): ?>
    <p>Data kuis dan keahlian bawahan Anda.</p>
<?php else: ?>
    <p>Data kuis dan keahlian Anda sendiri.</p>
<?php endif ?>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card card-body">
            <div>Pegawai dengan jawaban 100% benar</div>
            <div id="nilai-sempurna" class="h3 mb-0">-</div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card card-body">
            <div>Rata-rata nilai pegawai</div>
            <div id="rata-rata" class="h3 mb-0">-</div>
        </div>
    </div>
</div>

<h2 class="h6">Jawaban Benar per Pertanyaan</h2>

<table class="table table-bordered mb-4">
    <thead>
        <tr>
            <th>Pertanyaan</th>
            <th>Pegawai yang menjawab benar</th>
        </tr>
    </thead>
    <tbody id="tabel-pertanyaan"></tbody>
</table>

<div class="row">
    <div class="col-md-6 mb-4">
        <h2 class="h6">Rata-rata Nilai per Departemen</h2>
        <table class="table table-bordered">
            <thead>
                <tr><th>Departemen</th><th>Rata-rata nilai</th></tr>
            </thead>
            <tbody id="tabel-departemen"></tbody>
        </table>
    </div>
    <div class="col-md-6 mb-4">
        <h2 class="h6">Pegawai per Keahlian</h2>
        <table class="table table-bordered">
            <thead>
                <tr><th>Keahlian</th><th>Jumlah pegawai</th></tr>
            </thead>
            <tbody id="tabel-keahlian"></tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script src="<?= asset('js/dashboard/report/index.js') ?>"></script>
<?= $this->endSection() ?>