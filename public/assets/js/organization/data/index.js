function loadOrganisasi() {
    const request = api('GET', 'organisasi');

    request.done(function (response) {
        // $('#chart-organization').orgchart({
        //     data: response.data,
        //     nodeTitle: 'name', // baris pertama di kotak
        //     nodeContent: 'jabatan', // baris kedua di kotak
        //     verticalLevel: 3, // staff disusun ke bawah supaya chart tidak terlalu lebar
        //     createNode: function ($node, pegawai) {
        //         // baris ketiga di kotak
        //         $node.append($('<div class="content">').text(pegawai.departemen));
        //     },
        // });

        $('#chart-organization').orgchart({
            data: response.data,
            createNode: tampilkanTingkat,
        });
    });

    request.fail(showAlert);
}

// satu tingkat berisi kotak semua pegawai di tingkat itu
function tampilkanTingkat($node, tingkat) {
    $node.empty(); // hapus isi bawaan library

    if (tingkat.pegawai.length === 0) {
        $node.text('Belum ada pegawai');
        return;
    }

    tingkat.pegawai.forEach(function (pegawai) {
        const $kotak = $('<div class="d-inline-block m-1">');
        $kotak.append($('<div class="title">').text(pegawai.name));
        $kotak.append($('<div class="content">').text(pegawai.jabatan));
        $kotak.append($('<div class="content">').text(pegawai.departemen));

        $node.append($kotak);
    });
}


loadOrganisasi();