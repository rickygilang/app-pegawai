function loadDashboard() {
    const request = api('GET', 'dashboard');

    request.done(function (response) {
        const data = response.data;

        $('#nilai-sempurna').text(data.nilai_sempurna + ' dari ' + data.jumlah_pegawai);
        $('#rata-rata').text(data.rata_rata);

        isiTabel('#tabel-pertanyaan', data.pertanyaan);
        isiTabel('#tabel-departemen', data.departemen);
        isiTabel('#tabel-keahlian', data.keahlian);
    });

    request.fail(showAlert);
}

// ketiga tabel bentuknya sama: nama dan total
function isiTabel(tabel, rows) {
    rows.forEach(function (row) {
        const $baris = $('<tr>');
        $baris.append($('<td>').text(row.name));
        $baris.append($('<td>').text(row.total));

        $(tabel).append($baris);
    });
}

loadDashboard();