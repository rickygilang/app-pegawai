<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Chart Pegawai
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="h4 mb-3">Chart Pegawai</h1>

<div class="row">
    <div class="col-md-4 mb-4">
        <h2 class="h6">Pegawai per Gender</h2>
        <canvas id="chart-gender" role="img" aria-label="Pie chart jumlah pegawai per gender"></canvas>
    </div>
    <div class="col-md-8 mb-4">
        <h2 class="h6">Pegawai per Departemen</h2>
        <canvas id="chart-departemen" role="img" aria-label="Bar chart jumlah pegawai per departemen"></canvas>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script src="<?= asset('vendor/chart.umd.min.js') ?>"></script>
<script src="<?= asset('js/employee/report/chart/index.js') ?>"></script>
<?= $this->endSection() ?>