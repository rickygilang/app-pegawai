<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="h4">Dashboard</h1>
<p>Selamat datang, <?= esc(session('name')) ?>.</p>
<?= $this->endSection() ?>