/* OWNER DASHBOARD — owner.js */

// ─── Tab switching ───────────────────────────────────────────────────────────
function switchTab(tabId, element) {
    document.querySelectorAll('.tab-content').forEach(function(t) {
        t.classList.remove('active');
    });
    document.querySelectorAll('.menu-list li').forEach(function(m) {
        m.classList.remove('active');
    });

    var el = document.getElementById(tabId);
    if (el) el.classList.add('active');
    if (element) element.classList.add('active');

    // Close sidebar on mobile
    if (window.innerWidth <= 992) {
        var sidebar = document.getElementById('sidebar');
        if (sidebar) sidebar.classList.remove('show');
    }
}

// ─── Cetak laporan ────────────────────────────────────────────────────────────
function cetakLaporan(tipe) {
    var rows        = document.querySelectorAll('#tabelLaporan tbody tr');
    var printBody   = document.getElementById('printBody');
    var printTotal  = document.getElementById('printTotal');
    var printPeriode = document.getElementById('printPeriode');
    var printDate   = document.getElementById('printDate');

    if (!printBody || !printTotal || !printPeriode || !printDate) {
        console.error('Print area elements not found!');
        return;
    }

    printBody.innerHTML = '';
    var total = 0, no = 1;
    var filterValue = '', periodeText = '';

    if (tipe === 'harian') {
        filterValue = document.getElementById('reportDate').value;
        if (!filterValue) { alert('Pilih tanggal terlebih dahulu!'); return; }
        periodeText = 'Periode Harian: ' + filterValue;
    } else if (tipe === 'bulanan') {
        filterValue = document.getElementById('reportMonth').value;
        if (!filterValue) { alert('Pilih bulan terlebih dahulu!'); return; }
        periodeText = 'Periode Bulanan: ' + filterValue;
    } else {
        filterValue = document.getElementById('reportYear').value;
        periodeText = 'Tahun: ' + filterValue;
    }

    printPeriode.textContent = periodeText;
    printDate.textContent = new Date().toLocaleString('id-ID');

    rows.forEach(function(row) {
        var match = false;
        if (tipe === 'harian')  match = row.dataset.date  === filterValue;
        else if (tipe === 'bulanan') match = row.dataset.month === filterValue;
        else match = row.dataset.year === filterValue;

        if (match) {
            var cells = row.querySelectorAll('td');
            var tr = document.createElement('tr');
            tr.innerHTML = '<td>' + no + '</td>';

            // columns: ID(0), Customer(1), Tempat(2), Check-in(3), Check-out(4), Orang(5), Total(6), Status(7), Tgl Booking(8)
            [1, 2, 3, 4, 5, 6, 8].forEach(function(i) {
                var td = document.createElement('td');
                td.textContent = cells[i] ? cells[i].textContent.trim() : '-';
                tr.appendChild(td);
            });

            printBody.appendChild(tr);

            // Parse rupiah: remove dots and commas then parse
            var rawVal = cells[6] ? cells[6].textContent.trim().replace(/\./g, '').replace(/,/g, '') : '0';
            total += parseInt(rawVal) || 0;
            no++;
        }
    });

    if (no === 1) {
        printBody.innerHTML = '<tr><td colspan="8" style="text-align:center; padding:20px;">Tidak ada data transaksi pada periode ini.</td></tr>';
        printTotal.textContent = 'Rp 0';
    } else {
        printTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    setTimeout(function() { window.print(); }, 300);
}

// ─── DOMContentLoaded: set first tab active if none active ────────────────────
document.addEventListener('DOMContentLoaded', function() {
    var hasActive = document.querySelector('.tab-content.active');
    if (!hasActive) {
        var first = document.querySelector('.tab-content');
        if (first) first.classList.add('active');
        var firstMenu = document.querySelector('.menu-list li');
        if (firstMenu) firstMenu.classList.add('active');
    }
});
