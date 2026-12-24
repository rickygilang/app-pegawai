function loadChart() {
    const request = api('GET', 'pegawai/summary');

    request.done(function (response) {
        tampilkanGender(response.data.gender);
        tampilkanDepartemen(response.data.departemen);
    });

    request.fail(showAlert);
}

function tampilkanGender(rows) {
    const label = [];
    const jumlah = [];
    const warna = [];

    rows.forEach(function (row) {
        if (row.gender === 'W') {
            label.push('Wanita (' + row.jumlah + ')');
            warna.push('#eb6834');
        } else {
            label.push('Pria (' + row.jumlah + ')');
            warna.push('#2a78d6');
        }

        jumlah.push(row.jumlah);
    })

    new Chart($('#chart-gender'), {
        type: 'pie',
        data: {
            labels: label,
            datasets:[
                {
                    data: jumlah,
                    backgroundColor: warna
                },
            ],
        },
    });
}

function tampilkanDepartemen(rows) {
    const label = [];
    const jumlah = [];

    rows.forEach(function (row) {
        label.push(row.name + ' (' + row.jumlah + ')');
        jumlah.push(row.jumlah);
    });

    new Chart($('#chart-departemen'), {
        type: 'bar',
        data: {
            labels: label,
            datasets: [
                {
                    label: 'Jumlah pegawai',
                    data: jumlah,
                    backgroundColor: '#2a78d6'
                },
            ],
        },
        options: {
            plugins: { legend: {display: false } }, // hanya satu data, jadi tidak perlu legend
        },
    });
}

loadChart();