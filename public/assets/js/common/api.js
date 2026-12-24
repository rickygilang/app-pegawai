const BASE_URL = $('meta[name="base-url"]').attr('content');
const TOKEN = $('meta[name="api-token"]').attr('content');

function api(method, url, data)
{
    const options = {
        url: BASE_URL + 'api/' + url,
        method: method,
        dataType: 'json',
        contentType: 'application/json',
        headers: {},
    }

    if (TOKEN) {
        options.headers.Authorization = 'Bearer ' + TOKEN;
    }

    if (method === 'GET') {
        options.data = data; // jadi query url ?nama=nilai
    } else if (data) {
        options.data = JSON.stringify(data); // jadi body JSON
    }

    const request = $.ajax(options); // kirim request

    // token habis atau tidak valid
    request.fail(function (xhr) {
        if (xhr.status === 401 && TOKEN) {
            window.location.href = BASE_URL + 'login';
        }
    });

    return request;
}

function showAlert(xhr) {
    let message = 'Tidak dapat terhubung ke server';

    if (xhr.responseJSON) {
        message = xhr.responseJSON.message;
    }

    $('#alert').text(message).removeClass('d-none');
}

function showErrors($form, errors) {
    $.each(errors, function (field, message) {
        const $input = $form.find('[name="' + field + '"]');

        $input.addClass('is-invalid');
        $input.siblings('.invalid-feedback').text(message); // siblings() berarti elemen yang sejajar
    });
}

function clearErrors($form) {
    $('#alert').addClass('d-none');
    $form.find('.is-invalid').removeClass('is-invalid');
}

$('#btn-logout').on('click', function () {
    const request = api('POST', 'logout');

    request.done(function () {
        window.location.href = BASE_URL + 'login';
    });

    request.fail(showAlert);
});