<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Dibaca oleh api.js -->
    <meta name="base-url" content="<?= base_url() ?>">
    <meta name="api-token" content="<?= esc(session('token'), 'attr') ?>">

    <title><?= $this->renderSection('title') ?></title>
    <link rel="stylesheet" href="<?= asset('vendor/bootstrap.min.css') ?>">
    <?= $this->renderSection('css') ?>
</head>
<body>
    <!-- Menu -->
    <nav class="navbar navbar-expand-lg bg-light border-bottom mb-4">
        <div class="container">
            <span class="navbar-brand">Data Pegawai</span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('pegawai') ?>">Pegawai</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('pegawai/chart') ?>">Chart</a></li>

                    <?php if (session('isManager')): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('struktur-organisasi') ?>">Struktur Organisasi</a></li>
                    <?php endif ?>
                </ul>
                <span class="me-3"><?= esc(session('name')) ?> (<?= esc(session('jabatan')) ?>)</span>
                <button type="button" id="btn-logout" class="btn btn-outline-danger btn-sm">Logout</button>
            </div>
        </div>
    </nav>

    <!-- Isi halaman -->
    <main class="container">
        <div id="alert" class="alert alert-danger d-none"></div>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- jQuery harus dimuat lebih dulu karena dipakai file JS lainnya -->
    <script src="<?= asset('vendor/jquery.min.js') ?>"></script>
    <script src="<?= asset('vendor/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= asset('js/common/api.js') ?>"></script>
    <?= $this->renderSection('js') ?>
</body>
</html>