<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Pasien | AnemiaCare</title>

<style>
:root {
    --primary: #b42332;
    --primary-dark: #901c28;
    --primary-light: #fff0f1;
    --background: #faf8f8;
    --text: #292326;
    --muted: #81767a;
    --border: #eee3e4;
    --white: #ffffff;
    --green: #1f7a4d;
    --shadow: 0 5px 20px rgba(70, 25, 30, .045);
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: "Segoe UI", Arial, sans-serif;
    color: var(--text);
    background: var(--background);
    line-height: 1.5;
}

button, input, select {
    font: inherit;
}

button {
    cursor: pointer;
}

a {
    color: inherit;
    text-decoration: none;
}

button, a {
    -webkit-tap-highlight-color: transparent;
}

/* =========================
   LAYOUT & KONTEN UTAMA
========================= */

.app {
    display: flex;
    min-height: 100vh;
}

.main {
    flex: 1;
    min-width: 0;
    padding: 30px clamp(18px, 3vw, 42px) 40px;
}

.topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 27px;
}

.title-group {
    display: flex;
    align-items: center;
    gap: 12px;
}

.back-button {
    width: 37px;
    height: 37px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border: 1px solid var(--border);
    border-radius: 10px;
    background: var(--white);
    color: var(--primary);
    font-size: 22px;
    transition: .2s;
}

.back-button:hover {
    background: var(--primary-light);
}

.page-title {
    font-size: clamp(23px, 2.5vw, 30px);
    line-height: 1.25;
    letter-spacing: -.7px;
}

.page-subtitle {
    margin-top: 6px;
    color: var(--muted);
    font-size: 13px;
}

.user-button {
    width: 43px;
    height: 43px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 50%;
    background: #f6e0e2;
    color: var(--primary);
    font-weight: 700;
    font-size: 16px;
}

/* =========================
   RINGKASAN
========================= */

.summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.summary-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px 20px;
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 15px;
    box-shadow: var(--shadow);
}

.summary-icon {
    width: 43px;
    height: 43px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 12px;
    background: var(--primary-light);
    color: var(--primary);
    font-size: 20px;
}

.summary-label {
    color: var(--muted);
    font-size: 12px;
}

.summary-value {
    margin-top: 2px;
    font-size: 24px;
    font-weight: 700;
    line-height: 1.2;
}

.summary-card small {
    display: block;
    margin-top: 2px;
    color: var(--muted);
    font-size: 11px;
}

/* =========================
   PANEL TABEL
========================= */

.panel {
    overflow: hidden;
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 15px;
    box-shadow: var(--shadow);
}

.panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    padding: 22px 23px;
    border-bottom: 1px solid var(--border);
}

.panel-heading h2 {
    font-size: 17px;
}

.panel-heading p {
    margin-top: 4px;
    color: var(--muted);
    font-size: 12px;
}

.filters {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
}

.search-box {
    position: relative;
    width: 220px;
}

.search-icon {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: #93878a;
    pointer-events: none;
}

.search-box input {
    width: 100%;
    min-height: 42px;
    padding: 10px 12px 10px 37px;
    outline: none;
    border: 1px solid var(--border);
    border-radius: 10px;
    background: var(--white);
    font-size: 12px;
    transition: .2s;
}

.date-filter {
    width: 175px;
}

.date-filter input {
    width: 100%;
    min-height: 42px;
    padding: 10px 12px;
    outline: none;
    border: 1px solid var(--border);
    border-radius: 10px;
    background: var(--white);
    color: var(--text);
    font-size: 12px;
    transition: .2s;
}

.search-box input:focus,
.date-filter input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px #b4233210;
}

.btn {
    min-height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 15px;
    border: 1px solid transparent;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 600;
    transition: .2s;
    white-space: nowrap;
}

.btn-primary {
    background: var(--primary);
    color: var(--white);
}

.btn-primary:hover {
    background: var(--primary-dark);
    box-shadow: 0 4px 12px #b4233225;
}

.btn-outline {
    border-color: var(--border);
    background: var(--white);
    color: #63575a;
}

.btn-outline:hover {
    background: var(--primary-light);
}

.table-wrap {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

thead {
    background: #fff2f2;
}

th {
    padding: 15px 17px;
    color: #635357;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .35px;
    white-space: nowrap;
}

td {
    padding: 17px;
    border-bottom: 1px solid #f2ebec;
    font-size: 12px;
    vertical-align: middle;
}

tbody tr {
    transition: background .2s;
}

tbody tr:hover {
    background: #fffafa;
}

tbody tr:last-child td {
    border-bottom: none;
}

.row-number {
    color: #998b8e;
    font-weight: 600;
}

.patient-name {
    font-size: 13px;
    font-weight: 650;
    color: #34282b;
    white-space: nowrap;
}

.gender {
    white-space: nowrap;
}

.date-cell {
    white-space: nowrap;
    color: #6e6265;
}

.symptom-text {
    max-width: 180px;
    color: var(--muted);
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.result {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 650;
    white-space: nowrap;
}

.result::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.result.anemia {
    background: #f9e8e9;
    color: #b42332;
}

.result.non-anemia {
    background: #e9f8ef;
    color: #1f7a4d;
}

.action-buttons {
    display: flex;
    align-items: center;
    gap: 7px;
}

.action-btn {
    width: 33px;
    height: 33px;
    display: grid;
    place-items: center;
    border: 1px solid transparent;
    border-radius: 9px;
    background: transparent;
    font-size: 17px;
    transition: .2s;
}

.action-btn.detail {
    color: #347fc4;
}

.action-btn.detail:hover {
    background: #edf6ff;
    border-color: #d5e9fb;
}

.action-btn.delete {
    color: #d63848;
}

.action-btn.delete:hover {
    background: #fff0f1;
    border-color: #f5d6d9;
}

.action-btn .icon-delete {
    width: 16px;
    height: 16px;
    object-fit: contain;
    display: block;
}

.table-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 16px 22px;
    border-top: 1px solid var(--border);
    background: #fffdfd;
}

.table-info {
    color: var(--muted);
    font-size: 11px;
}

.pagination {
    display: flex;
    align-items: center;
    gap: 5px;
}

.page-btn {
    display: grid;
    place-items: center;
    min-width: 30px;
    height: 30px;
    padding: 0 8px;
    border: 1px solid var(--border);
    border-radius: 8px;
    background: var(--white);
    color: #75696c;
    font-size: 11px;
}

.page-btn.active {
    border-color: var(--primary);
    background: var(--primary);
    color: var(--white);
}

.page-btn:disabled {
    opacity: .4;
    cursor: not-allowed;
}

.empty-state {
    padding: 35px 15px;
    color: var(--muted);
    text-align: center;
    font-size: 13px;
}

.footer-note {
    margin-top: 22px;
    color: #a19799;
    text-align: center;
    font-size: 11px;
}

/* =========================
   MODAL DETAIL
========================= */

.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(31, 20, 22, 0.55);
    backdrop-filter: blur(4px);
}

.modal-overlay.show {
    display: flex;
}

.modal {
    width: 100%;
    max-width: 520px;
    max-height: 90vh;
    overflow-y: auto;
    border: 1px solid #f0e4e5;
    border-radius: 18px;
    background: var(--white);
    box-shadow: 0 24px 70px rgba(40, 10, 15, 0.20);
}

.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 15px;
    padding: 24px 26px 20px;
    border-bottom: 1px solid #f1e8e9;
}

.modal-header h2 {
    margin: 1px 0 5px;
    color: var(--text);
    font-size: 19px;
    font-weight: 700;
}

.modal-header p {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.6;
}

.close-btn {
    width: 35px;
    height: 35px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border: 0;
    border-radius: 9px;
    background: #f8f5f5;
    color: #76686b;
    font-size: 23px;
    transition: .2s;
}

.close-btn:hover {
    background: var(--primary-light);
    color: var(--primary);
}

.modal-body {
    padding: 24px 26px;
}

.detail-item {
    padding: 12px 0;
    border-bottom: 1px solid #f1e8e9;
}

.detail-item:last-child {
    border-bottom: 0;
}

.detail-label {
    margin-bottom: 4px;
    color: var(--muted);
    font-size: 11px;
}

.detail-value {
    font-size: 14px;
    font-weight: 600;
    color: var(--text);
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 18px 26px 24px;
    border-top: 1px solid #f1e8e9;
    background: #fffdfd;
}

@media (max-width: 1050px) {
    .panel-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .filters {
        width: 100%;
        justify-content: flex-start;
    }

    .search-box {
        flex: 1;
        max-width: 300px;
    }

    table {
        min-width: 780px;
    }
}

@media (max-width: 760px) {
    .app {
        display: block;
    }

    .main {
        padding: 22px 14px 30px;
    }

    .topbar {
        margin-bottom: 20px;
    }

    .page-title {
        font-size: 23px;
    }

    .page-subtitle {
        font-size: 12px;
    }

    .user-button {
        width: 37px;
        height: 37px;
    }

    .summary-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .summary-card {
        padding: 14px 16px;
    }

    .panel-heading {
        padding: 17px;
    }

    .filters {
        flex-direction: column;
        align-items: stretch;
    }

    .search-box,
    .date-filter {
        width: 100%;
        max-width: none;
    }

    th, td {
        padding: 13px;
    }

    .table-footer {
        padding: 14px;
    }

    .modal-header {
        padding: 19px 18px;
    }

    .modal-body {
        padding: 20px 18px;
    }

    .modal-footer {
        padding: 16px 18px 19px;
    }
}
</style>
</head>

<body>
<div class="app">

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar', ['active' => 'riwayat'])

    <!-- KONTEN UTAMA -->
    <main class="main">

        <header class="topbar">
            <div>
                <div class="title-group">
                    <a href="{{ url('/admin/dashboard') }}" class="back-button" aria-label="Kembali">←</a>
                    <h1 class="page-title">Riwayat Pasien</h1>
                </div>
                <p class="page-subtitle">
                    Lihat daftar pasien yang telah melakukan skrining.
                </p>
            </div>

            <div class="user-button" title="{{ Auth::user()->name ?? 'Administrator' }}">
                {{ mb_strtoupper(mb_substr(Auth::user()->name ?? 'A', 0, 1)) }}
            </div>
        </header>

        <!-- RINGKASAN -->
        <section class="summary-grid">
            <div class="summary-card">
                <div class="summary-icon">▤</div>
                <div>
                    <div class="summary-label">Total Skrining</div>
                    <div class="summary-value" id="totalPatients">3</div>
                    <small>Data yang ditampilkan</small>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">♡</div>
                <div>
                    <div class="summary-label">Hasil Anemia</div>
                    <div class="summary-value" id="anemiaCount">2</div>
                    <small>Hasil skrining anemia</small>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">✓</div>
                <div>
                    <div class="summary-label">Hasil Non-Anemia</div>
                    <div class="summary-value" id="nonAnemiaCount">1</div>
                    <small>Hasil skrining non-anemia</small>
                </div>
            </div>
        </section>

        <!-- TABEL RIWAYAT -->
        <section class="panel">
            <div class="panel-heading">
                <div>
                    <h2>Daftar Riwayat Skrining</h2>
                    <p>Gunakan pencarian atau filter tanggal untuk menemukan data.</p>
                </div>

                <div class="filters">
                    <label class="search-box">
                        <span class="search-icon">⌕</span>
                        <input
                            type="search"
                            id="searchName"
                            placeholder="Cari nama pasien..."
                            aria-label="Cari nama pasien"
                        >
                    </label>

                    <div class="date-filter">
                        <input
                            type="date"
                            id="filterDate"
                            aria-label="Filter tanggal skrining"
                            title="Filter tanggal skrining"
                        >
                    </div>

                    <button type="button" class="btn btn-outline" id="resetFilter">
                        Reset
                    </button>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Tanggal Skrining</th>
                            <th>Usia</th>
                            <th>Gejala</th>
                            <th>Hasil</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="patientTable">
                        @foreach ($riwayat as $item)
                            @php
                                $gejalaText = implode(', ', $item->gejalaDialami()) ?: 'Tidak ada gejala dicatat';
                            @endphp
                            <tr data-date="{{ $item->created_at->format('Y-m-d') }}" data-id="{{ $item->id }}">
                                <td class="row-number">{{ $loop->iteration }}.</td>
                                <td class="patient-name">{{ $item->nama }}</td>
                                <td class="gender">{{ $item->jenis_kelamin }}</td>
                                <td class="date-cell">{{ $item->created_at->format('d/m/Y') }}</td>
                                <td>{{ $item->usia }}</td>
                                <td class="symptom-text" title="{{ $gejalaText }}">{{ $gejalaText }}</td>
                                <td>
                                    @if ($item->isAnemia())
                                        <span class="result anemia">Anemia</span>
                                    @else
                                        <span class="result non-anemia">Non-Anemia</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="action-btn detail" onclick="showDetails(this)" title="Lihat detail" aria-label="Lihat detail {{ $item->nama }}">⌕</button>
                                        <button type="button" class="action-btn delete" onclick="deletePatient(this)" title="Hapus data" aria-label="Hapus {{ $item->nama }}">
                                            <img src="{{ asset('images/delete.png') }}" alt="Hapus" class="icon-delete">
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="empty-state" id="emptyState" hidden>
                    Data pasien tidak ditemukan. Coba ubah kata pencarian atau filter tanggal.
                </div>
            </div>

            <div class="table-footer">
                <div class="table-info" id="tableInfo">
                    Menampilkan 1–3 dari 3 data
                </div>
                <div class="pagination">
                    <button type="button" class="page-btn" disabled aria-label="Halaman sebelumnya">‹</button>
                    <button type="button" class="page-btn active">1</button>
                    <button type="button" class="page-btn" disabled aria-label="Halaman berikutnya">›</button>
                </div>
            </div>
        </section>

        <footer class="footer-note">
            AnemiaCare · Sistem Deteksi Dini Anemia Berbasis Website
        </footer>
    </main>
</div>

<!-- MODAL DETAIL PASIEN -->
<div class="modal-overlay" id="detailModal" role="dialog" aria-modal="true" aria-labelledby="detailTitle">
    <div class="modal">
        <div class="modal-header">
            <div>
                <h2 id="detailTitle">Detail Riwayat Pasien</h2>
                <p>Informasi skrining pasien yang dipilih.</p>
            </div>
            <button type="button" class="close-btn" onclick="closeDetails()" aria-label="Tutup">×</button>
        </div>

        <div class="modal-body" id="detailContent"></div>

        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeDetails()">Tutup</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('patientTable');
    const searchInput = document.getElementById('searchName');
    const dateInput = document.getElementById('filterDate');

    function hapusDiServer(url, method, body) {
        return fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: body ? JSON.stringify(body) : null
        }).then(function (response) {
            if (!response.ok) {
                alert('Data gagal dihapus. Muat ulang halaman lalu coba lagi.');
                throw new Error('Hapus gagal');
            }
        });
    }

    function getRows() {
        return Array.from(table.querySelectorAll('tr'));
    }

    function updateSummary() {
        const rows = getRows();
        const anemia = rows.filter(function (row) {
            return row.querySelector('.result').classList.contains('anemia');
        }).length;

        document.getElementById('totalPatients').textContent = rows.length;
        document.getElementById('anemiaCount').textContent = anemia;
        document.getElementById('nonAnemiaCount').textContent = rows.length - anemia;
    }

    function updateNumbers() {
        getRows().forEach(function (row, index) {
            row.querySelector('.row-number').textContent = (index + 1) + '.';
        });
    }

    function filterTable() {
        const keyword = searchInput.value.toLowerCase().trim();
        const selectedDate = dateInput.value;
        const rows = getRows();
        let visible = 0;

        rows.forEach(function (row) {
            const name = row.querySelector('.patient-name').textContent.toLowerCase();
            const date = row.dataset.date || '';
            const matchesName = name.includes(keyword);
            const matchesDate = !selectedDate || date === selectedDate;
            const show = matchesName && matchesDate;

            row.style.display = show ? '' : 'none';

            if (show) visible++;
        });

        document.getElementById('emptyState').hidden = visible > 0;

        document.getElementById('tableInfo').textContent =
            'Menampilkan ' + visible + ' dari ' + rows.length + ' data';
    }

    searchInput.addEventListener('input', filterTable);
    dateInput.addEventListener('change', filterTable);

    document.getElementById('resetFilter').addEventListener('click', function () {
        searchInput.value = '';
        dateInput.value = '';
        filterTable();
    });

    window.deletePatient = function (button) {
        const row = button.closest('tr');
        const name = row.querySelector('.patient-name').textContent.trim();

        if (confirm('Apakah kamu yakin ingin menghapus riwayat pasien ' + name + '? Data akan dihapus permanen.')) {
            hapusDiServer(
                '{{ url('/admin/riwayat-pasien') }}/' + encodeURIComponent(row.dataset.id),
                'DELETE',
                null
            ).then(function () {
                row.remove();
                updateNumbers();
                updateSummary();
                filterTable();
            });
        }
    };

    window.showDetails = function (button) {
        const row = button.closest('tr');
        const cells = row.querySelectorAll('td');

        const name = row.querySelector('.patient-name').textContent.trim();
        const gender = row.querySelector('.gender').textContent.trim();
        const date = row.querySelector('.date-cell').textContent.trim();
        const age = cells[4].textContent.trim();
        const symptoms = row.querySelector('.symptom-text').textContent.trim();
        const result = row.querySelector('.result').textContent.trim();

        const content = document.getElementById('detailContent');
        content.replaceChildren();

        const details = [
            ['Nama pasien', name],
            ['Jenis kelamin', gender],
            ['Tanggal skrining', date],
            ['Usia', age + ' tahun'],
            ['Gejala yang dicatat', symptoms],
            ['Hasil skrining', result]
        ];

        details.forEach(function (item) {
            const wrapper = document.createElement('div');
            wrapper.className = 'detail-item';

            const label = document.createElement('div');
            label.className = 'detail-label';
            label.textContent = item[0];

            const value = document.createElement('div');
            value.className = 'detail-value';
            value.textContent = item[1];

            wrapper.append(label, value);
            content.appendChild(wrapper);
        });

        document.getElementById('detailModal').classList.add('show');
        document.body.style.overflow = 'hidden';
    };

    window.closeDetails = function () {
        document.getElementById('detailModal').classList.remove('show');
        document.body.style.overflow = '';
    };

    document.getElementById('detailModal').addEventListener('click', function (event) {
        if (event.target === this) window.closeDetails();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            window.closeDetails();
        }
    });

    updateNumbers();
    updateSummary();
    filterTable();
});
</script>
</body>
</html>
