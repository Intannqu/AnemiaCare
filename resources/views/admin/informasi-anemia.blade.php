<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Anemia | AnemiaCare</title>

    <style>
        /* ===== MODAL EDIT INFORMASI ANEMIA ===== */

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
            animation: fadeIn 0.2s ease;
        }

        .modal-card {
            width: 100%;
            max-width: 560px;
            max-height: 90vh;
            overflow-y: auto;
            background: #fff;
            border: 1px solid #f0e4e5;
            border-radius: 18px;
            box-shadow: 0 24px 70px rgba(40, 10, 15, 0.20);
            animation: slideUp 0.25s ease;
        }

        .modal-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            padding: 24px 26px 20px;
            border-bottom: 1px solid #f1e8e9;
        }

        .modal-heading {
            display: flex;
            align-items: flex-start;
            gap: 13px;
        }

        .modal-icon {
            display: grid;
            place-items: center;
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #fff0f1;
            color: #b42332;
            font-size: 22px;
        }

        .modal-header h2 {
            margin: 1px 0 5px;
            color: #292326;
            font-size: 19px;
            font-weight: 700;
        }

        .modal-header p {
            color: #81767a;
            font-size: 12px;
            line-height: 1.6;
        }

        .modal-close {
            display: grid;
            place-items: center;
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            border: none;
            border-radius: 9px;
            background: #f8f5f5;
            color: #76686b;
            font-size: 23px;
            cursor: pointer;
            transition: 0.2s;
        }

        .modal-close:hover {
            background: #fff0f1;
            color: #b42332;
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

        .required-mark {
            color: #b42332;
        }

        .form-control {
            display: block;
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e6dadd;
            border-radius: 10px;
            outline: none;
            background: #fff;
            color: #292326;
            font-size: 13px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control::placeholder {
            color: #b0a5a8;
        }

        .form-control:focus {
            border-color: #b42332;
            box-shadow: 0 0 0 3px rgba(180, 35, 50, 0.09);
        }

        textarea.form-control {
            min-height: 155px;
            resize: vertical;
            line-height: 1.7;
        }

        .field-hint {
            margin-top: 7px;
            color: #8d8184;
            font-size: 11px;
        }

        .modal-error {
            display: none;
            margin-bottom: 15px;
            padding: 11px 13px;
            border: 1px solid #f4d0d4;
            border-radius: 9px;
            background: #fff3f4;
            color: #a21f2d;
            font-size: 12px;
        }

        .modal-error.show {
            display: block;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 18px 26px 24px;
            border-top: 1px solid #f1e8e9;
            background: #fffdfd;
        }

        .modal-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 11px 19px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 650;
            cursor: pointer;
            transition: 0.2s;
        }

        .modal-btn-cancel {
            border-color: #e7dcde;
            background: #fff;
            color: #62575a;
        }

        .modal-btn-cancel:hover {
            background: #f8f5f5;
        }

        .modal-btn-save {
            background: #b42332;
            color: #fff;
        }

        .modal-btn-save:hover {
            background: #901c28;
            box-shadow: 0 4px 12px rgba(180, 35, 50, 0.2);
        }

        .modal-btn:focus-visible,
        .modal-close:focus-visible {
            outline: 3px solid rgba(180, 35, 50, 0.25);
            outline-offset: 2px;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 520px) {
            .modal-overlay {
                padding: 12px;
            }

            .modal-card {
                border-radius: 14px;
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

            .modal-header h2 {
                font-size: 17px;
            }

            .modal-footer .modal-btn {
                flex: 1;
                padding: 11px 12px;
            }
        }

        :root {
            --primary: #b42332;
            --primary-dark: #901c28;
            --primary-light: #fff0f1;
            --sidebar: #fff7f7;
            --background: #faf8f8;
            --text: #292326;
            --muted: #81767a;
            --border: #eee3e4;
            --white: #ffffff;
            --shadow: 0 5px 20px rgba(70, 25, 30, .045);
        }

- {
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

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input {
            font: inherit;
        }

        button, a {
            -webkit-tap-highlight-color: transparent;
        }

        /* LAYOUT */
        .app {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            flex: 0 0 255px;
            display: flex;
            flex-direction: column;
            padding: 25px 17px 18px;
            background: var(--sidebar);
            border-right: 1px solid var(--border);
        }

        .brand {
            padding: 3px 8px 35px;
        }

        .brand-row {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--primary);
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            color: white;
            background: var(--primary);
            border-radius: 13px;
            font-size: 24px;
        }

        .brand-name {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .brand-caption {
            display: block;
            margin: 4px 0 0 49px;
            color: #9e525a;
            font-size: 9px;
        }

        .nav-label {
            padding: 0 12px 10px;
            color: #a39a9c;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .menu {
            display: grid;
            gap: 7px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: 10px;
            color: #62585b;
            font-size: 14px;
            transition: .2s;
        }

        .menu-icon {
            width: 23px;
            text-align: center;
            font-size: 18px;
        }

        .menu a:hover {
            background: #f9e8e9;
            color: var(--primary);
        }

        .menu a.active {
            background: var(--primary);
            color: white;
            font-weight: 600;
            box-shadow: 0 5px 12px #b4233220;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 8px;
            border-top: 1px solid var(--border);
        }

        .avatar {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #f5dadd;
            color: var(--primary);
            font-weight: 700;
        }

        .profile-info strong {
            display: block;
            font-size: 13px;
        }

        .profile-info span {
            color: var(--muted);
            font-size: 11px;
        }

        .logout {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            color: #776b6d;
            font-size: 13px;
            border-radius: 9px;
        }

        .logout:hover {
            color: var(--primary);
            background: #f9e8e9;
        }

        /* KONTEN UTAMA */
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

        .title-row {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .back-link {
            display: grid;
            place-items: center;
            width: 37px;
            height: 37px;
            flex-shrink: 0;
            border-radius: 10px;
            color: var(--primary);
            background: white;
            border: 1px solid var(--border);
            font-size: 22px;
            transition: .2s;
        }

        .back-link:hover {
            background: var(--primary-light);
        }

        h1 {
            font-size: clamp(23px, 2.5vw, 30px);
            line-height: 1.25;
            letter-spacing: -.7px;
        }

        .page-subtitle {
            margin-top: 6px;
            color: var(--muted);
            font-size: 13px;
        }

        .top-avatar {
            display: grid;
            place-items: center;
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            border-radius: 50%;
            color: var(--primary);
            background: #f6e0e2;
            font-weight: 700;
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
            display: grid;
            place-items: center;
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            border-radius: 12px;
            background: white;
            color: var(--primary);
            font-size: 21px;
        }

        .intro h2 {
            font-size: 15px;
            margin-bottom: 3px;
        }

        .intro p {
            color: var(--muted);
            font-size: 12px;
        }

        /* KARTU KONTEN */
        .content-card {
            overflow: hidden;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 22px 23px;
            border-bottom: 1px solid var(--border);
        }

        .card-header h2 {
            font-size: 17px;
        }

        .card-header p {
            margin-top: 4px;
            color: var(--muted);
            font-size: 12px;
        }

        .card-tools {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }

        /* PENCARIAN */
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
            border: 1px solid var(--border);
            border-radius: 10px;
            outline: none;
            background: #fff;
            font-size: 12px;
            transition: .2s;
        }

        .search-box input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px #b4233210;
        }

        /* TOMBOL */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 15px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            box-shadow: 0 4px 12px #b4233225;
        }

        .btn-secondary {
            background: white;
            border-color: var(--border);
            color: #63575a;
        }

        .btn-secondary:hover {
            background: var(--primary-light);
        }

        /* TABEL */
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

        .number-cell {
            color: #998b8e;
            font-weight: 600;
        }

        .info-title {
            font-size: 13px;
            font-weight: 650;
            color: #34282b;
        }

        .description {
            max-width: 240px;
            color: var(--muted);
            line-height: 1.6;
        }

        .date {
            color: #6e6265;
            white-space: nowrap;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .action-btn {
            display: grid;
            place-items: center;
            width: 33px;
            height: 33px;
            border: 1px solid transparent;
            border-radius: 9px;
            background: transparent;
            cursor: pointer;
            font-size: 17px;
            transition: .2s;
        }

        .edit-btn {
            color: #347fc4;
        }

        .edit-btn:hover {
            background: #edf6ff;
            border-color: #d5e9fb;
        }

        .edit-btn .icon-edit,
        .delete-btn .icon-delete {
            width: 16px;
            height: 16px;
            object-fit: contain;
            display: block;
        }

        .delete-btn {
            color: #d63848;
        }

        .delete-btn:hover {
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
            background: #fffdfd;
            border-top: 1px solid var(--border);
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
            background: white;
            color: #75696c;
            font-size: 11px;
            cursor: pointer;
        }

        .page-btn.current {
            color: white;
            background: var(--primary);
            border-color: var(--primary);
        }

        .page-btn:disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        .empty-state {
            padding: 35px 15px;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
        }

        .footer-note {
            margin-top: 22px;
            text-align: center;
            color: #a19799;
            font-size: 11px;
        }

        /* RESPONSIVE */
        @media (max-width: 1050px) {
            .sidebar {
                width: 220px;
                flex-basis: 220px;
            }

            .card-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .card-tools {
                width: 100%;
                justify-content: space-between;
            }

            .search-box {
                width: 100%;
                max-width: 300px;
            }
        }

        @media (max-width: 720px) {
            .app {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 15px;
                border-right: 0;
                border-bottom: 1px solid var(--border);
            }

            .brand {
                padding: 0 5px 17px;
            }

            .brand-name {
                font-size: 21px;
            }

            .nav-label {
                display: none;
            }

            .menu {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 6px;
            }

            .menu a {
                padding: 10px;
                gap: 7px;
                font-size: 12px;
            }

            .sidebar-bottom {
                display: none;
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

            .page-subtitle {
                font-size: 12px;
            }

            .top-avatar {
                width: 37px;
                height: 37px;
            }

            .intro {
                padding: 15px;
            }

            .intro p {
                font-size: 11px;
            }

            .card-header {
                padding: 17px;
            }

            .card-tools {
                align-items: stretch;
                flex-direction: column;
            }

            .search-box {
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
        }

        /* ===== TAMBAHAN: kategori, status, notifikasi, form tambah/edit ===== */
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

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 650;
            white-space: nowrap;
        }

        .badge-kategori {
            background: #f9e8e9;
            color: #b42332;
        }

        .badge-on {
            background: #e9f8ef;
            color: #1f7a4d;
        }

        .badge-off {
            background: #f1eeee;
            color: #7b6f72;
        }

        .actions form {
            margin: 0;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 120px;
            gap: 14px;
        }

        select.form-control {
            appearance: auto;
        }

        .check-row {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #383034;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .check-row input {
            width: 16px;
            height: 16px;
            accent-color: #b42332;
        }

        @media (max-width: 520px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="app">

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar', ['active' => 'informasi'])

    <!-- KONTEN UTAMA -->
    <main class="main">

        <header class="topbar">
            <div>
                <div class="title-row">
                    <a href="{{ route('admin.dashboard') }}"
                       class="back-link"
                       aria-label="Kembali ke dashboard">←</a>
                    <h1>Informasi Anemia</h1>
                </div>
                <p class="page-subtitle">
                    Kelola informasi dan edukasi mengenai anemia.
                </p>
            </div>

            <div class="top-avatar" title="{{ Auth::user()->name ?? 'Administrator' }}">
                {{ mb_strtoupper(mb_substr(Auth::user()->name ?? 'A', 0, 1)) }}
            </div>
        </header>

        @if (session('status'))
            <div class="flash" role="status">{{ session('status') }}</div>
        @endif

        <!-- INFORMASI HALAMAN -->
        <section class="intro">
            <div class="intro-icon">♡</div>
            <div>
                <h2>Kelola Informasi Anemia</h2>
                <p>
                    Informasi di sini tampil langsung di halaman beranda pengunjung.
                    Atur kategori, urutan, dan status tampil tiap informasi.
                </p>
            </div>
        </section>

        <!-- TABEL INFORMASI -->
        <section class="content-card">
            <div class="card-header">
                <div>
                    <h2>Daftar Informasi</h2>
                    <p>Daftar konten edukasi anemia yang tersedia.</p>
                </div>

                <div class="card-tools">
                    <label class="search-box">
                        <span class="search-icon">⌕</span>
                        <input
                            type="search"
                            id="searchInput"
                            placeholder="Cari judul informasi..."
                            aria-label="Cari judul informasi">
                    </label>

                    <button type="button" class="btn btn-primary" onclick="bukaModal(null)">
                        <span>＋</span>
                        Tambah Informasi
                    </button>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul Informasi</th>
                            <th>Kategori</th>
                            <th>Deskripsi Singkat</th>
                            <th>Status</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="infoTable">
                        @foreach ($daftar as $item)
                            <tr data-info="{{ json_encode([
                                'id' => $item->id,
                                'kategori' => $item->kategori,
                                'judul' => $item->judul,
                                'deskripsi' => $item->deskripsi,
                                'ikon' => $item->ikon,
                                'urutan' => $item->urutan,
                                'aktif' => $item->aktif,
                            ]) }}">
                                <td class="number-cell">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    <div class="info-title">{{ $item->judul }}</div>
                                </td>
                                <td>
                                    <span class="badge badge-kategori">{{ $kategori[$item->kategori] ?? $item->kategori }}</span>
                                </td>
                                <td>
                                    <div class="description">{{ mb_strimwidth($item->deskripsi, 0, 90, '…') }}</div>
                                </td>
                                <td>
                                    @if ($item->aktif)
                                        <span class="badge badge-on">Tampil</span>
                                    @else
                                        <span class="badge badge-off">Disembunyikan</span>
                                    @endif
                                </td>
                                <td class="date">{{ $item->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="actions">
                                        <button type="button"
                                                class="action-btn edit-btn"
                                                title="Edit informasi"
                                                aria-label="Edit {{ $item->judul }}"
                                                onclick="bukaModal(JSON.parse(this.closest('tr').dataset.info))">
                                            <img src="{{ asset('images/edit.png') }}" alt="Edit" class="icon-edit">
                                        </button>

                                        <form method="POST"
                                              action="{{ route('admin.informasi-anemia.destroy', $item) }}"
                                              data-judul="{{ $item->judul }}"
                                              onsubmit="return konfirmasiHapus(this)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="action-btn delete-btn"
                                                    title="Hapus informasi"
                                                    aria-label="Hapus {{ $item->judul }}">
                                                <img src="{{ asset('images/delete.png') }}" alt="Hapus" class="icon-delete">
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div id="emptyState" class="empty-state" @if ($daftar->isNotEmpty()) hidden @endif>
                    @if ($daftar->isEmpty())
                        Belum ada informasi. Klik "Tambah Informasi" untuk membuat yang pertama.
                    @else
                        Informasi yang dicari tidak ditemukan.
                    @endif
                </div>
            </div>

            <div class="table-footer">
                <div class="table-info" id="tableInfo">
                    Menampilkan {{ $daftar->count() }} informasi
                </div>

                <div class="pagination">
                    <button class="page-btn" type="button" disabled>‹</button>
                    <button class="page-btn current" type="button">1</button>
                    <button class="page-btn" type="button" disabled>›</button>
                </div>
            </div>
        </section>

        <footer class="footer-note">
            AnemiaCare · Sistem Deteksi Dini Anemia Berbasis Website
        </footer>

    </main>

</div>


<!-- POP-UP TAMBAH / EDIT INFORMASI -->
<div class="modal-overlay"
     id="infoModal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modalTitle">

    <div class="modal-card">

        <div class="modal-header">
            <div class="modal-heading">
                <div class="modal-icon" id="modalIcon">＋</div>
                <div>
                    <h2 id="modalTitle">Tambah Informasi Anemia</h2>
                    <p id="modalSubtitle">Isi informasi edukasi yang akan tampil di beranda.</p>
                </div>
            </div>

            <button type="button"
                    class="modal-close"
                    onclick="tutupModal()"
                    aria-label="Tutup pop-up">
                &times;
            </button>
        </div>

        <form id="infoForm" method="POST" action="{{ route('admin.informasi-anemia.store') }}">
            @csrf
            <input type="hidden" name="_method" value="PUT" id="methodField" disabled>
            <input type="hidden" name="_id" value="{{ old('_id') }}" id="idField">

            <div class="modal-body">

                <div class="modal-error" id="modalError" role="alert"></div>

                <div class="form-row form-group">
                    <div>
                        <label for="fKategori">
                            Kategori <span class="required-mark">*</span>
                        </label>
                        <select id="fKategori" name="kategori" class="form-control" required>
                            @foreach ($kategori as $kunci => $nama)
                                <option value="{{ $kunci }}" @if (old('kategori') === $kunci) selected @endif>{{ $nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="fUrutan">Urutan</label>
                        <input type="number"
                               id="fUrutan"
                               name="urutan"
                               class="form-control"
                               min="0"
                               max="999"
                               placeholder="Otomatis"
                               value="{{ old('urutan') }}">
                    </div>
                </div>

                <div class="form-group">
                    <label for="fJudul">
                        Judul Informasi <span class="required-mark">*</span>
                    </label>
                    <input type="text"
                           id="fJudul"
                           name="judul"
                           class="form-control"
                           placeholder="Contoh: Pengertian Anemia"
                           maxlength="150"
                           value="{{ old('judul') }}"
                           required>
                </div>

                <div class="form-group">
                    <label for="fDeskripsi">
                        Deskripsi Informasi <span class="required-mark">*</span>
                    </label>
                    <textarea id="fDeskripsi"
                              name="deskripsi"
                              class="form-control"
                              placeholder="Tuliskan deskripsi informasi anemia..."
                              maxlength="5000"
                              required>{{ old('deskripsi') }}</textarea>
                    <p class="field-hint">
                        Gunakan bahasa yang mudah dipahami pengunjung.
                    </p>
                </div>

                <div class="form-group">
                    <label for="fIkon">Ikon (emoji, opsional)</label>
                    <input type="text"
                           id="fIkon"
                           name="ikon"
                           class="form-control"
                           placeholder="Contoh: 🥗"
                           maxlength="16"
                           value="{{ old('ikon') }}">
                    <p class="field-hint">
                        Dipakai pada kartu kategori Pencegahan. Kosongkan untuk ikon bawaan.
                    </p>
                </div>

                <label class="check-row">
                    <input type="checkbox" name="aktif" value="1" id="fAktif" @if (old('judul') === null || old('aktif')) checked @endif>
                    Tampilkan di halaman pengunjung
                </label>

            </div>

            <div class="modal-footer">
                <button type="button"
                        class="modal-btn modal-btn-cancel"
                        onclick="tutupModal()">
                    Batal
                </button>
                <button type="submit"
                        class="modal-btn modal-btn-save">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>


<script>
    const URL_SIMPAN = @json(route('admin.informasi-anemia.store'));
    const URL_UBAH = @json(url('/admin/informasi-anemia'));

    const searchInput = document.getElementById('searchInput');
    const tableBody = document.getElementById('infoTable');
    const emptyState = document.getElementById('emptyState');
    const tableInfo = document.getElementById('tableInfo');

    const modal = document.getElementById('infoModal');
    const form = document.getElementById('infoForm');
    const methodField = document.getElementById('methodField');
    const idField = document.getElementById('idField');
    const modalError = document.getElementById('modalError');

    // Pencarian judul, kategori, dan deskripsi
    function filterTable() {
        const keyword = searchInput.value.toLowerCase().trim();
        const rows = Array.from(tableBody.querySelectorAll('tr'));
        let visibleCount = 0;

        rows.forEach(function (row) {
            const match = row.innerText.toLowerCase().includes(keyword);
            row.style.display = match ? '' : 'none';
            if (match) {
                visibleCount++;
            }
        });

        if (rows.length > 0) {
            emptyState.hidden = visibleCount !== 0;
            emptyState.textContent = 'Informasi yang dicari tidak ditemukan.';
        }

        tableInfo.textContent = keyword
            ? 'Menampilkan ' + visibleCount + ' hasil pencarian'
            : 'Menampilkan ' + visibleCount + ' informasi';
    }

    searchInput.addEventListener('input', filterTable);

    // Konfirmasi sebelum menghapus
    function konfirmasiHapus(formHapus) {
        return confirm(
            'Hapus informasi "' + formHapus.dataset.judul + '"? ' +
            'Informasi ini juga akan hilang dari halaman pengunjung.'
        );
    }

    // data = null untuk tambah, objek informasi untuk edit.
    // pertahankan = true: pakai isian yang sudah ada (setelah validasi server gagal).
    function bukaModal(data, pertahankan) {
        const edit = !!(data && data.id);

        form.action = edit ? URL_UBAH + '/' + data.id : URL_SIMPAN;
        methodField.disabled = !edit;
        idField.value = edit ? data.id : '';

        document.getElementById('modalTitle').textContent =
            edit ? 'Edit Informasi Anemia' : 'Tambah Informasi Anemia';
        document.getElementById('modalSubtitle').textContent = edit
            ? 'Perbarui informasi edukasi anemia dengan mudah.'
            : 'Isi informasi edukasi yang akan tampil di beranda.';
        document.getElementById('modalIcon').textContent = edit ? '✎' : '＋';

        if (!pertahankan) {
            document.getElementById('fKategori').value = edit ? data.kategori : 'penyebab';
            document.getElementById('fUrutan').value = edit && data.urutan !== null ? data.urutan : '';
            document.getElementById('fJudul').value = edit ? data.judul : '';
            document.getElementById('fDeskripsi').value = edit ? data.deskripsi : '';
            document.getElementById('fIkon').value = edit && data.ikon ? data.ikon : '';
            document.getElementById('fAktif').checked = edit ? !!data.aktif : true;
            modalError.classList.remove('show');
        }

        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
        setTimeout(function () { document.getElementById('fJudul').focus(); }, 100);
    }

    function tutupModal() {
        modal.classList.remove('show');
        document.body.style.overflow = '';
        modalError.classList.remove('show');
    }

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            tutupModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('show')) {
            tutupModal();
        }
    });

    @if ($errors->any())
        // Validasi server gagal: buka kembali pop-up dengan isian sebelumnya
        modalError.textContent = @json($errors->first());
        modalError.classList.add('show');
        bukaModal({ id: @json(old('_id') ?: null) }, true);
    @endif
</script>

</body>
</html>
