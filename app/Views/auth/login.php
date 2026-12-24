<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="base-url" content="<?= base_url() ?>">
    <title>Login</title>

    <link rel="stylesheet" href="<?= asset('vendor/bootstrap.min.css') ?>">
</head>
<body class="bg-light">
    <div class="container py-5" style="max-width: 400px">
        <h1 class="h4 mb-3 text-center">Login</h1>

        <div id="alert" class="alert alert-danger d-none"></div>

        <form id="form-login" class="card card-body" novalidate> <!-- novalidate mematikan validasi browser, sehingga pesan dari controller yang tampil -->
            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" autocomplete="username" autofocus>
                <div class="invalid-feedback"></div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" autocomplete="current-password">
                <div class="invalid-feedback"></div>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>

    <script src="<?= asset('vendor/jquery.min.js') ?>"></script>
    <script src="<?= asset('js/common/api.js') ?>"></script>
    <script src="<?= asset('js/auth/login.js') ?>"></script>
</body>

</html>