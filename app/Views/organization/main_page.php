<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>
Struktur Organisasi
<?= $this->endSection() ?>

<?= $this->section('css') ?>
<link rel="stylesheet" href="<?= asset('vendor/jquery.orgchart.min.css') ?>">
<style>.orgchart { background-image: none; }</style> <!-- hilangkan latar kotak-kotak -->
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="h4 mb-3">Struktur Organisasi</h1>

<div id="chart-organization" class="overflow-auto text-center mb-4"></div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script src="<?= asset('vendor/jquery.orgchart.min.js') ?>"></script>
<script src="<?= asset('js/organization/data/index.js') ?>"></script>
<?= $this->endSection() ?>