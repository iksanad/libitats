/**
 * datatables-simple-demo.js
 * Menginisialisasi Simple DataTables untuk semua tabel
 * Mendukung selector berdasarkan class (.table-datatable) maupun ID (#datatablesSimple)
 */
window.addEventListener('DOMContentLoaded', function () {
    if (typeof simpleDatatables === 'undefined') return;

    const dtOptions = {
        searchable: true,
        fixedHeight: false,
        perPage: 10,
        labels: {
            placeholder: "Cari data...",
            perPage: "baris per halaman",
            noRows: "Tidak ada data yang ditemukan",
            info: "Menampilkan {start} sampai {end} dari {rows} data",
        }
    };

    const initialized = new WeakSet();

    // Inisialisasi berdasarkan class
    document.querySelectorAll('.table-datatable').forEach(function (table) {
        if (!initialized.has(table)) {
            initialized.add(table);
            new simpleDatatables.DataTable(table, dtOptions);
        }
    });

    // Inisialisasi berdasarkan ID (legacy support)
    const legacyTable = document.getElementById('datatablesSimple');
    if (legacyTable && !initialized.has(legacyTable)) {
        initialized.add(legacyTable);
        new simpleDatatables.DataTable(legacyTable, dtOptions);
    }
});
