$('#form-pegawai').on('submit', function (event) {
    event.preventDefault();

    const $form = $('#form-pegawai');
    const $button = $('#btn-simpan');

    // kumpulkan keahliahan yang dicentang
    const keahlian = [];

    $('[name="keahlian"]:checked').each(function () {
        keahlian.push($(this).val());
    })

    const data = {
        name: $('#name').val(),
        gender: $('[name="gender"]:checked').val(),
        jabatanid: $('#jabatanid').val(),
        address: $('#address').val(),
        keahlian: keahlian.join(','), // menjadi "1,3,5"
    }

    // tanpa ID = tambah, dengan ID = ubah
    let method = 'POST';
    let url = 'pegawai';

    if (ID_PEGAWAI) {
        method = 'PUT';
        url = 'pegawai/' + ID_PEGAWAI;
    }

    clearErrors($form);
    $button.prop('disabled', true); // cegah double click

    const request = api(method, url, data);

    request.done(function (response) {
        $('#pesan-berhasil').text(response.message);

        const modal = new bootstrap.Modal('#modal-berhasil');
        modal.show();
    })

    request.fail(function (xhr) {
        if (xhr.status === 422) {
            showErrors($form, xhr.responseJSON.errors);
        } else {
            showAlert(xhr);
        }

        $button.prop('disabled', false);
    });
});