$('#form-login').on('submit', function (event) {
    event.preventDefault(); // cegah form pindah halaman

    const $form = $('#form-login');
    const $button = $form.find('button');

    clearErrors($form);
    $button.prop('disabled', true); // cegah double click, add property disabled ke tombol

    const request = api('POST', 'login', {
        username: $('#username').val(),
        password: $('#password').val(),
    });

    request.done(function () {
        window.location.href = BASE_URL + 'dashboard';
    });

    request.fail(function (xhr) {
        if (xhr.status === 422) {
            showErrors($form, xhr.responseJSON.errors);
        } else {
            showAlert(xhr);
        }

        $button.prop('disabled', false);
    })
});