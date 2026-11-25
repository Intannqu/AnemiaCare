<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Gejala | AnemiaCare</title>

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
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: var(--background);
    color: var(--text);
    line-height: 1.5;
}

button, input, textarea, select {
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

.app {
    display: flex;
    min-height: 100vh;
}

/* MAIN CONTENT */
.main {
    flex: 1;
    min-width: 0;
    padding: 30px clamp(18px, 3vw, 42px) 40px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 27px;
}

.heading {
    display: flex;
    align-items: center;
    gap: 12px;
}

.back {
    width: 37px;
    height: 37px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border: 1px solid var(--border);
    border-radius: 10px;
    background: var(--white);
    color: var(--primary);
    font-size: 22px;
    transition: .2s;
}

.back:hover {
    background: var(--primary-light);
}

h1 {
    font-size: clamp(23px, 2.5vw, 30px);
    line-height: 1.25;
    letter-spacing: -.7px;
}

.subtitle {
    margin-top: 6px;
    font-size: 13px;
    color: var(--muted);
}

.user-button {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: #f6e0e2;
    color: var(--primary);
    font-weight: 700;
    font-size: 16px;
}

/* INTRO */
.intro {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 19px 21px;
    margin-bottom: 24px;
    border: 1px solid #f3dfe1;
    border-radius: 14px;
    background: linear-gradient(110deg, #fff0f1, #fffafa);
}

.intro-icon {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    background: var(--white);
    color: var(--primary);
    border-radius: 12px;
    font-size: 21px;
}

.intro h2 {
    font-size: 15px;
    margin-bottom: 3px;
}

.intro p {
    font-size: 12px;
    color: var(--muted);
}

/* STATISTICS */
.stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px 20px;
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 15px;
    box-shadow: var(--shadow);
}

.stat-icon {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    background: var(--primary-light);
    color: var(--primary);
    border-radius: 12px;
    font-size: 20px;
}

.stat-card small {
    display: block;
    font-size: 12px;
    color: var(--muted);
    margin-bottom: 2px;
}

.stat-card strong {
    display: block;
    font-size: 24px;
    line-height: 1.2;
    color: var(--text);
}

/* TABLE */
.panel {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 15px;
    overflow: hidden;
    box-shadow: var(--shadow);
}

.panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 22px 23px;
    border-bottom: 1px solid var(--border);
}

.panel-header h2 {
    font-size: 17px;
}

.panel-header p {
    font-size: 12px;
    color: var(--muted);
    margin-top: 4px;
}

.tools {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
}

.search {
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

.search input {
    width: 100%;
    min-height: 42px;
    padding: 10px 12px 10px 37px;
    border: 1px solid var(--border);
    border-radius: 10px;
    outline: none;
    background: var(--white);
    font-size: 12px;
    transition: .2s;
}

.search input:focus,
.form-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px #b4233210;
}

.btn {
    min-height: 42px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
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

.btn-secondary {
    background: var(--white);
    border-color: var(--border);
    color: #63575a;
}

.btn-secondary:hover {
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

.no {
    color: #998b8e;
    font-weight: 600;
}

.symptom-name {
    font-size: 13px;
    font-weight: 650;
    color: #34282b;
}

.description {
    min-width: 180px;
    max-width: 280px;
    color: var(--muted);
    line-height: 1.6;
}

.status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 650;
    white-space: nowrap;
}

.status::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.status.active {
    color: var(--green);
    background: #e9f8ef;
}

.status.inactive {
    color: #7b6f72;
    background: #f1eeee;
}

.actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.icon-btn {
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

.icon-btn.edit {
    color: #347fc4;
}

.icon-btn.edit:hover {
    background: #edf6ff;
    border-color: #d5e9fb;
}

.icon-btn .icon-edit,
.icon-btn .icon-delete {
    width: 16px;
    height: 16px;
    object-fit: contain;
    display: block;
}

.icon-btn.delete {
    color: #d63848;
}

.icon-btn.delete:hover {
    background: #fff0f1;
    border-color: #f5d6d9;
}

.table-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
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

.empty-state {
    padding: 35px 15px;
    text-align: center;
    color: var(--muted);
    font-size: 13px;
}

.footer {
    margin-top: 22px;
    text-align: center;
    font-size: 11px;
    color: #a19799;
}

/* MODAL */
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
    max-width: 560px;
    max-height: 90vh;
    overflow-y: auto;
    background: var(--white);
    border: 1px solid #f0e4e5;
    border-radius: 18px;
    box-shadow: 0 24px 70px rgba(40, 10, 15, 0.20);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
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
    flex-shrink: 0;
    display: grid;
    place-items: center;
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

.form-group {
    margin-bottom: 21px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #383034;
    font-size: 13px;
    font-weight: 650;
}

.required {
    color: var(--primary);
}

.form-control {
    display: block;
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #e6dadd;
    border-radius: 10px;
    outline: none;
    background: var(--white);
    font-size: 13px;
    color: var(--text);
    transition: border-color .2s, box-shadow .2s;
}

textarea.form-control {
    min-height: 115px;
    resize: vertical;
    line-height: 1.7;
}

.hint {
    margin-top: 7px;
    font-size: 11px;
    color: #8d8184;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 18px 26px 24px;
    border-top: 1px solid #f1e8e9;
    background: #fffdfd;
}

.form-error {
    display: none;
    padding: 11px 13px;
    margin-bottom: 15px;
    border: 1px solid #f4d0d4;
    border-radius: 9px;
    background: #fff3f4;
    color: #a21f2d;
    font-size: 12px;
}

.form-error.show {
    display: block;
}

@media (max-width: 1050px) {
    .panel-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .tools {
        width: 100%;
        justify-content: space-between;
    }

    .search {
        width: 100%;
        max-width: 300px;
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

    h1 {
        font-size: 23px;
    }

    .subtitle {
        font-size: 12px;
    }

    .user-button {
        width: 37px;
        height: 37px;
    }

    .intro {
        padding: 15px;
    }

    .intro p {
        font-size: 11px;
    }

    .stats {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .stat-card {
        padding: 14px 16px;
    }

    .panel-header {
        padding: 17px;
    }

    .tools {
        align-items: stretch;
        flex-direction: column;
    }

    .search {
        max-width: none;
    }

    .btn-primary {
        width: 100%;
    }

    table {
        min-width: 690px;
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

    .modal-footer .btn {
        flex: 1;
    }
}

/* NOTIFIKASI (TAMBAHAN) */
.flash {
    margin: 0 0 18px;
    padding: 13px 16px;
    border: 1px solid #cfe9db;
    border-radius: 11px;
    background: #effaf3;
    color: #1f7a4d;
    font-size: 13px;
    font-weight: 600;
}

.flash.error {
    border-color: #f1c4c8;
    background: #fff0f1;
    color: #9b1f2c;
}

.badge-inti {
    display: inline-block;
    margin-left: 6px;
    padding: 2px 7px;
    border-radius: 20px;
    background: #f1eeee;
    color: #74686b;
    font-size: 10px;
    font-weight: 650;
}

.inline-form {
    display: inline;
    margin: 0;
}
</style>
</head>

<body>
<div class="app">

@include('admin.partials.sidebar', ['active' => 'gejala'])

@php
    $total = $daftar->count();
    $aktif = $daftar->where('aktif', true)->count();
@endphp

<main class="main">
    <header class="topbar">
        <div>
            <div class="heading">
                <a href="{{ route('admin.dashboard') }}" class="back" aria-label="Kembali">←</a>
                <h1>Data Gejala</h1>
            </div>
            <p class="subtitle">Kelola data gejala yang digunakan pada sistem.</p>
        </div>
        <div class="user-button" title="{{ Auth::user()->name ?? 'Administrator' }}">
            {{ mb_strtoupper(mb_substr(Auth::user()->name ?? 'A', 0, 1)) }}
        </div>
    </header>

    @if (session('status'))
        <div class="flash" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any() && ! old('_mode'))
        <div class="flash error" role="alert">{{ $errors->first() }}</div>
    @endif

    <section class="intro">
        <div class="intro-icon">☷</div>
        <div>
            <h2>Pengelolaan Data Gejala</h2>
            <p>Kelola nama, deskripsi, dan status gejala untuk sistem deteksi dini anemia.</p>
        </div>
    </section>

    <section class="stats">
        <div class="stat-card">
            <div class="stat-icon">☷</div>
            <div><small>Total gejala</small><strong>{{ $total }}</strong></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">✓</div>
            <div><small>Gejala aktif</small><strong>{{ $aktif }}</strong></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">○</div>
            <div><small>Gejala nonaktif</small><strong>{{ $total - $aktif }}</strong></div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-header">
            <div>
                <h2>Daftar Gejala</h2>
                <p>Tambah, edit, atau hapus data gejala pada sistem.</p>
            </div>
            <div class="tools">
                <label class="search">
                    <span class="search-icon">⌕</span>
                    <input id="searchInput" type="search" placeholder="Cari nama gejala..." aria-label="Cari gejala">
                </label>
                <button type="button" class="btn btn-primary" onclick="openAddModal()">
                    <span>＋</span>
                    Tambah Gejala
                </button>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama gejala</th>
                        <th>Deskripsi singkat</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="symptomTable">
                    @foreach ($daftar as $item)
                        <tr data-gejala="{{ json_encode([
                            'id' => $item->id,
                            'nama' => $item->nama,
                            'deskripsi' => $item->deskripsi,
                            'aktif' => $item->aktif,
                            'inti' => $item->inti,
                            'url' => route('admin.data-gejala.update', $item),
                        ], JSON_UNESCAPED_UNICODE) }}">
                            <td class="no">{{ $loop->iteration }}.</td>
                            <td>
                                <div class="symptom-name">
                                    {{ $item->nama }}
                                    @if ($item->inti)
                                        <span class="badge-inti">Atribut model</span>
                                    @endif
                                </div>
                            </td>
                            <td><div class="description">{{ $item->deskripsi }}</div></td>
                            <td>
                                <span class="status {{ $item->aktif ? 'active' : 'inactive' }}">{{ $item->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                            </td>
                            <td>
                                <div class="actions">
                                    <button class="icon-btn edit" type="button" onclick="openEditModal(this)" title="Edit">
                                        <img src="{{ asset('images/edit.png') }}" alt="Edit" class="icon-edit">
                                    </button>

                                    @unless ($item->inti)
                                        <form method="POST"
                                              action="{{ route('admin.data-gejala.destroy', $item) }}"
                                              class="inline-form"
                                              data-nama="{{ $item->nama }}"
                                              onsubmit="return confirm('Apakah kamu yakin ingin menghapus gejala &quot;' + this.dataset.nama + '&quot;?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="icon-btn delete" type="submit" title="Hapus">
                                                <img src="{{ asset('images/delete.png') }}" alt="Hapus" class="icon-delete">
                                            </button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="empty-state" id="emptyState" hidden>Data gejala tidak ditemukan.</div>
        </div>

        <div class="table-footer">
            <div class="table-info" id="tableInfo">Menampilkan {{ $total ? '1–'.$total : '0' }} dari {{ $total }} data</div>
            <div>Halaman 1</div>
        </div>
    </section>

    <footer class="footer">AnemiaCare · Sistem Deteksi Dini Anemia Berbasis Website</footer>
</main>
</div>

<!-- POP-UP TAMBAH / EDIT -->
<div class="modal-overlay" id="symptomModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal">
        <div class="modal-header">
            <div>
                <h2 id="modalTitle">Tambah Gejala</h2>
                <p id="modalSubtitle">Isi data gejala dengan lengkap dan jelas.</p>
            </div>
            <button type="button" class="close-btn" onclick="closeModal()" aria-label="Tutup">×</button>
        </div>

        <form id="symptomForm" method="POST" action="{{ route('admin.data-gejala.store') }}">
            @csrf
            <input type="hidden" name="_method" id="methodInput" value="POST" disabled>
            <input type="hidden" name="_mode" id="modeInput" value="add">
            <input type="hidden" name="_id" id="idInput" value="">

            <div class="modal-body">
                <div class="form-error" id="formError"></div>

                <div class="form-group">
                    <label for="symptomName">Nama gejala <span class="required">*</span></label>
                    <input class="form-control" id="symptomName" name="nama" type="text" maxlength="120" placeholder="Contoh: Pusing" required>
                    <p class="hint">Gunakan nama gejala yang singkat dan mudah dipahami.</p>
                </div>

                <div class="form-group">
                    <label for="symptomDescription">Deskripsi singkat <span class="required">*</span></label>
                    <textarea class="form-control" id="symptomDescription" name="deskripsi" maxlength="1000" placeholder="Jelaskan gejala secara singkat..." required></textarea>
                </div>

                <div class="form-group">
                    <label for="symptomStatus">Status <span class="required">*</span></label>
                    <select class="form-control" id="symptomStatus" name="aktif">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                    <p class="hint" id="statusHint" hidden>Atribut model Naive Bayes selalu aktif dan tidak dapat dinonaktifkan.</p>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-primary" id="saveButton">Simpan Gejala</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const storeUrl = @json(route('admin.data-gejala.store'));

    const table = document.getElementById('symptomTable');
    const modal = document.getElementById('symptomModal');
    const form = document.getElementById('symptomForm');
    const methodInput = document.getElementById('methodInput');
    const modeInput = document.getElementById('modeInput');
    const idInput = document.getElementById('idInput');
    const nameInput = document.getElementById('symptomName');
    const descriptionInput = document.getElementById('symptomDescription');
    const statusInput = document.getElementById('symptomStatus');
    const statusHint = document.getElementById('statusHint');
    const errorBox = document.getElementById('formError');
    const searchInput = document.getElementById('searchInput');

    function filterTable() {
        const keyword = searchInput.value.toLowerCase().trim();
        const rows = Array.from(table.querySelectorAll('tr'));
        let visibleCount = 0;

        rows.forEach(function (row) {
            const matches = row.textContent.toLowerCase().includes(keyword);
            row.style.display = matches ? '' : 'none';

            if (matches) visibleCount++;
        });

        document.getElementById('emptyState').hidden = visibleCount > 0;

        document.getElementById('tableInfo').textContent = keyword
            ? 'Menampilkan ' + visibleCount + ' hasil pencarian'
            : 'Menampilkan ' + (visibleCount ? '1–' + visibleCount : '0') + ' dari ' + rows.length + ' data';
    }

    function showModal() {
        errorBox.classList.remove('show');
        errorBox.textContent = '';
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';

        setTimeout(function () {
            nameInput.focus();
        }, 100);
    }

    window.openAddModal = function () {
        form.reset();
        form.action = storeUrl;
        methodInput.disabled = true;
        modeInput.value = 'add';
        idInput.value = '';
        statusInput.disabled = false;
        statusHint.hidden = true;

        document.getElementById('modalTitle').textContent = 'Tambah Gejala';
        document.getElementById('modalSubtitle').textContent = 'Isi data gejala dengan lengkap dan jelas.';
        document.getElementById('saveButton').textContent = 'Simpan Gejala';

        showModal();
    };

    window.openEditModal = function (button) {
        const row = button.closest('tr');

        if (!row) return;

        const data = JSON.parse(row.dataset.gejala);

        form.action = data.url;
        methodInput.value = 'PUT';
        methodInput.disabled = false;
        modeInput.value = 'edit';
        idInput.value = data.id;

        nameInput.value = data.nama;
        descriptionInput.value = data.deskripsi;
        statusInput.value = data.aktif ? '1' : '0';

        // Atribut inti model selalu aktif.
        statusInput.disabled = data.inti;
        statusHint.hidden = !data.inti;

        document.getElementById('modalTitle').textContent = 'Edit Data Gejala';
        document.getElementById('modalSubtitle').textContent = 'Perbarui informasi gejala yang dipilih.';
        document.getElementById('saveButton').textContent = 'Simpan Perubahan';

        showModal();
    };

    window.closeModal = function () {
        modal.classList.remove('show');
        document.body.style.overflow = '';
        errorBox.classList.remove('show');
    };

    searchInput.addEventListener('input', filterTable);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) window.closeModal();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('show')) {
            window.closeModal();
        }
    });

    @if ($errors->any() && old('_mode'))
        // Validasi gagal: tampilkan kembali modal beserta isian sebelumnya.
        @if (old('_mode') === 'edit' && old('_id'))
            form.action = @json(route('admin.data-gejala.update', (int) old('_id')));
            methodInput.value = 'PUT';
            methodInput.disabled = false;
            modeInput.value = 'edit';
            idInput.value = @json((int) old('_id'));
            document.getElementById('modalTitle').textContent = 'Edit Data Gejala';
            document.getElementById('saveButton').textContent = 'Simpan Perubahan';
        @endif
        nameInput.value = @json(old('nama', ''));
        descriptionInput.value = @json(old('deskripsi', ''));
        errorBox.textContent = @json($errors->first());
        errorBox.classList.add('show');
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    @endif
});
</script>
</body>
</html>
