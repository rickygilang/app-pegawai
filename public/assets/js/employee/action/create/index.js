const ID_PEGAWAI = new URLSearchParams(window.location.search).get('id'); // pegawai/form = tambah, pegawai/form?id=5 = ubah

function loadDropdown() {
    const request = api('GET', 'pegawai/dropdown');

    request.done(function (response) {
        tampilkanJabatan(response.data.jabatan)
        tampilkanKeahlian(response.data.keahlian);

        // data pegawai dimuat setelah pilihannya ada
        if (ID_PEGAWAI) {
            loadPegawai();
        } else {
            $('#btn-simpan').prop('disabled', false);
        }
    });

    request.fail(showAlert);
}

function tampilkanJabatan(rows) {
    rows.forEach(function (jabatan) {
        const $option = $('<option>');
        $option.val(jabatan.id);
        $option.text(jabatan.name);
        
        $('#jabatanid').append($option);
    });
}

function tampilkanKeahlian(rows) {
    rows.forEach(function (keahlian) {
        const $input = $('<input type="checkbox" class="form-check-input me-1" name="keahlian">');
        $input.attr('id', 'keahlian-' + keahlian.id);
        $input.val(keahlian.id);

        const $label = $('<label class="me-3">');
        $label.attr('for', 'keahlian-' + keahlian.id);
        $label.text(keahlian.name);

        $('#error-keahlian').before($input, $label)
    });
}

// ambil data pegawai
function loadPegawai() {
    const request = api('GET', 'pegawai/' + ID_PEGAWAI);

    request.done(function (response) {
        const pegawai = response.data;

        $('#id').val(pegawai.id);
        $('#name').val(pegawai.name);
        $('#jabatanid').val(pegawai.jabatanid);
        $('#address').val(pegawai.address);

        // radio dan checkbox: val([...]) mencentang pilihan yang nilainya cocok
        $('[name="gender"]').val([pegawai.gender]);
        $('[name="keahlian"]').val(pegawai.keahlian.split(',')); // "1,3,5" → ["1", "3", "5"]
        
        // versi panjang
        // $('[name="gender"]').each(function () {
        //     if ($(this).val() === pegawai.gender) {
        //         $(this).prop('checked', true);
        //     } else {
        //         $(this).prop('checked', false);
        //     }
        // });

        // var daftarKeahlian = pegawai.keahlian.split(',');
        // $('[name="keahlian"]').each(function () {
        //     if (daftarKeahlian.includes($(this).val())) {
        //         $(this).prop('checked', true);
        //     } else {
        //         $(this).prop('checked', false);
        //     }
        // });

        $('#btn-simpan').prop('disabled', false);
    });

    request.fail(showAlert);
}

if (ID_PEGAWAI) {
    $('#judul').text('Ubah Pegawai');
}

loadDropdown();