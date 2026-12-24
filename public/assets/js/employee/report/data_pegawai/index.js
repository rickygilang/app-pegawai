let halaman = 1;

function loadPegawai() {
    const request = api('GET', 'pegawai', {
        search: $('#search').val(),
        gender: $('#gender').val(),
        page: halaman,
    })

    request.done(function (response) {
        const data = response.data;

        halaman = data.page;
        $('#alert').addClass('d-none');
        
        tampilkanTable(data.rows);
        tampilkanHalaman(data);
    });

    request.fail(showAlert);
}

function tampilkanTable(rows) {
    const $table = $('#table-pegawai');

    $table.empty();

    if (rows.length === 0) {
        $table.append('<tr><td colspan="6" class="text-center">Data tidak ditemukan</td></tr>')
        return;
    }

    rows.forEach(function (pegawai) {
        let gender = 'Pria';

        if (pegawai.gender === 'W') {
            gender = 'Wanita';
        }

        const $baris = $('<tr>');
        $baris.append($('<td>').text(pegawai.name));
        $baris.append($('<td>').text(gender));
        $baris.append($('<td>').text(pegawai.jabatan));
        $baris.append($('<td>').text(pegawai.departemen));
        $baris.append($('<td>').text(pegawai.address));

        const $edit = $('<a class="btn btn-warning btn-sm me-1">Edit</a>');
        $edit.attr('href', BASE_URL + 'pegawai/form?id=' + pegawai.id);

        const $hapus = $('<button type="button" class="btn btn-danger btn-sm">Hapus</button>');
        $hapus.on('click', function () {
            hapusPegawai(pegawai);
        });

        $baris.append($('<td class="text-nowrap">').append($edit, $hapus));

        $table.append($baris);
    });
}

function tampilkanHalaman(data) {
    $('#info-halaman').text('Halaman ' + data.page + ' dari ' + data.total_page + ' (' + data.total + ' pegawai)');
    $('#btn-sebelumnya').prop('disabled', data.page <= 1);
    $('#btn-berikutnya').prop('disabled', data.page >= data.total_page);
}

function hapusPegawai(pegawai) {
    if (! confirm('Hapus pegawai ' + pegawai.name + '?')) {
        return;
    }

    const request = api('DELETE', 'pegawai/' + pegawai.id);

    request.done(loadPegawai);
    request.fail(showAlert);
}

$('#form-filter').on('submit', function (event) {
    event.preventDefault();

    halaman = 1; // pencarian baru selalu mulai dari halaman pertama
    loadPegawai();
});

$('#btn-sebelumnya').on('click', function () {
    halaman = halaman - 1;
    loadPegawai();
});

$('#btn-berikutnya').on('click', function () {
    halaman = halaman + 1;
    loadPegawai();
});

loadPegawai(); // tampilkan data saat halaman pertama dibuka