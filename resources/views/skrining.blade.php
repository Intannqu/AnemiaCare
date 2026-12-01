<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skrining Anemia | AnemiaCare</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-anemiacare.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-anemiacare.png') }}">

    <style>
        /* ===== PENGATURAN DASAR ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Poppins", "Segoe UI", Arial, sans-serif;
            color: #20191a;
            background: #ffffff;
            font-size: 15px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select {
            font: inherit;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            width: 100%;
            background: #ffffff;
        }

        .navbar-container {
            max-width: 1360px;
            min-height: 110px;
            padding: 20px 36px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .logo-img {
            display: block;
            height: 46px;
            width: auto;
            object-fit: contain;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-link {
            padding: 9px 0;
            white-space: nowrap;
            font-size: 14px;
            border-bottom: 2px solid transparent;
        }

        .nav-link:hover,
        .nav-link.active {
            border-bottom-color: #b42332;
            color: #b42332;
        }

        .login-button {
            border: 1px solid #302727;
            border-radius: 5px;
            min-width: 170px;
            padding: 8px 18px;
            text-align: center;
            font-size: 14px;
            white-space: nowrap;
        }

        .login-button:hover {
            background: #fff0f0;
        }

        /* ===== KONTEN HALAMAN ===== */
        .page-container {
            max-width: 1360px;
            margin: auto;
            padding: 22px 32px 65px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            font-size: 15px;
        }

        .back-link:hover {
            color: #c91e36;
        }

        .page-heading {
            margin-bottom: 16px;
        }

        .page-heading h1 {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .page-heading p {
            font-size: 17px;
        }

        /* ===== LAYOUT UTAMA (TETAP 2 KOLOM DI SAMPING) ===== */
        .screening-layout {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(260px, 1fr);
            gap: 20px;
            align-items: start;
        }

        .screening-main {
            min-width: 0;
        }

        /* ===== KARTU ===== */
        .screening-card {
            background: #fff6f7;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .card-title {
            background: #f8e4df;
            border-bottom: 1px solid #e9c9c3;
            padding: 8px 13px;
            font-size: 23px;
            font-weight: 600;
        }

        .card-content {
            padding: 13px 10px 20px;
        }

        /* ===== FORM DATA DIRI ===== */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px 35px;
        }

        .form-field {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .form-field label {
            font-size: 17px;
            margin: 0 4px 3px;
        }

        .form-field input,
        .form-field select {
            width: 100%;
            min-height: 35px;
            padding: 6px 8px;
            border: 1px solid #c9baba;
            border-radius: 2px;
            background: #ffffff;
            color: #282020;
            outline: none;
        }

        .form-field input:focus,
        .form-field select:focus {
            border-color: #e65360;
            box-shadow: 0 0 0 2px #f9dddd;
        }

        .form-field input[readonly] {
            background: #f3eeee;
            cursor: not-allowed;
        }

        /* ===== DAFTAR GEJALA ===== */
        .instruction {
            font-size: 17px;
            margin: -7px 5px 30px;
        }

        .symptom-list {
            display: flex;
            flex-direction: column;
            gap: 27px;
        }

        .symptom-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 145px;
            align-items: center;
            gap: 10px;
        }

        .symptom-question {
            min-height: 52px;
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-radius: 16px;
            background: #f0eaea;
            font-size: 15px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .radio-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .radio-group label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
            font-size: 12px;
            color: #645b5b;
            cursor: pointer;
        }

        .radio-group input {
            width: 16px;
            height: 16px;
            accent-color: #fa555b;
            cursor: pointer;
        }

        /* ===== TOMBOL ===== */
        .button-container {
            padding: 0 20px;
            margin-top: -14px;
            margin-bottom: 30px;
        }

        .result-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            min-width: 175px;
            padding: 9px 16px;
            border: 1px solid #1d1515;
            background: #fa8588;
            color: #1d1515;
            cursor: pointer;
            font-size: 14px;
            transition: background .2s;
        }

        .result-button:hover {
            background: #f36d74;
        }

        .button-arrow {
            font-size: 20px;
        }

        /* ===== PANEL KANAN ===== */
        .screening-sidebar {
            position: sticky;
            top: 20px;
            display: flex;
            flex-direction: column;
            gap: 24px;
            min-width: 0;
        }

        .sidebar-card {
            padding: 15px 13px;
            background: #fff0f0;
            border-radius: 17px;
        }

        .sidebar-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            font-size: 18px;
            font-weight: 600;
        }

        .sidebar-icon {
            font-size: 22px;
        }

        .instruction-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .instruction-item {
            display: grid;
            grid-template-columns: 16px minmax(0, 1fr);
            gap: 12px;
            align-items: start;
        }

        .instruction-dot {
            width: 15px;
            height: 15px;
            margin-top: 5px;
            border: 1px solid #775858;
            border-radius: 50%;
            background: #d99a9a;
        }

        .instruction-item p {
            font-size: 14px;
            line-height: 1.6;
        }

        .blood-pressure-card p {
            font-size: 14px;
            line-height: 1.6;
        }

        /* ===== PESAN VALIDASI ===== */
        .message {
            display: none;
            padding: 12px 14px;
            margin: 0 0 20px;
            border-radius: 8px;
            font-size: 14px;
        }

        .message.error {
            display: block;
            color: #9e1b2b;
            background: #ffe7e9;
            border: 1px solid #f1b5bc;
        }

        /* ===== RESPONSIVE TABLET ===== */
        @media (max-width: 950px) {
            .navbar-container {
                flex-wrap: wrap;
                gap: 18px;
            }

            .nav-menu {
                gap: 16px;
            }
        }

        /* ===== RESPONSIVE HP ===== */
        @media (max-width: 600px) {
            .navbar-container {
                padding: 16px;
                min-height: auto;
            }

            .nav-menu {
                width: 100%;
                flex-wrap: wrap;
                justify-content: flex-start;
                gap: 8px 18px;
            }

            .nav-link {
                font-size: 13px;
            }

            .login-button {
                min-width: 130px;
            }

            .page-container {
                padding: 18px 15px 35px;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .page-heading p {
                font-size: 15px;
            }

            .screening-layout {
                grid-template-columns: 1fr;
            }

            .screening-sidebar {
                position: static;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .card-title {
                font-size: 21px;
            }

            .symptom-row {
                grid-template-columns: 1fr;
                gap: 9px;
            }

            .symptom-question {
                font-size: 14px;
            }

            .radio-group {
                justify-content: flex-start;
                gap: 30px;
                padding-left: 8px;
            }

            .radio-group label {
                font-size: 13px;
            }

            .symptom-list {
                gap: 22px;
            }

            .button-container {
                padding: 0 5px;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="navbar-container">
            <a href="{{ url('/') }}" class="logo">
                <img src="{{ asset('images/logo-anemiacare.png') }}" alt="AnemiaCare" class="logo-img">
            </a>

            <nav class="nav-menu">
                <a href="{{ url('/#informasi') }}" class="nav-link">Informasi Anemia</a>
                <a href="{{ url('/tentang-sistem') }}" class="nav-link">Tentang Sistem</a>
                <a href="{{ url('/skrining') }}" class="nav-link active">Skrining Anemia</a>
            </nav>

            <a href="{{ url('/admin/login') }}" class="login-button">Login Admin</a>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="page-container">
        <a href="{{ url('/') }}" class="back-link">← Kembali ke Beranda</a>

        <div class="page-heading">
            <h1>Skrining Anemia</h1>
            <p>Isi data diri dan gejala yang Anda alami untuk mengetahui risiko anemia.</p>
        </div>

        <!-- LAYOUT 2 KOLOM: FORM DI KIRI, PETUNJUK & TEKANAN DARAH DI KANAN -->
        <div class="screening-layout">

            <!-- KOLOM KIRI -->
            <div class="screening-main">
                @if ($errors->any())
                    <div class="message error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div id="validationMessage" class="message"></div>

                <form id="screeningForm" method="POST" action="{{ url('/skrining') }}">
                    @csrf

                    <!-- DATA DIRI -->
                    <section class="screening-card">
                        <div class="card-title">Data Diri</div>
                        <div class="card-content">
                            <div class="form-grid">
                                <div class="form-field">
                                    <label for="nama">Nama Lengkap</label>
                                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
                                </div>

                                <div class="form-field">
                                    <label for="jenis_kelamin">Jenis Kelamin</label>
                                    <select id="jenis_kelamin" name="jenis_kelamin" required>
                                        <option value="" disabled {{ old('jenis_kelamin') ? '' : 'selected' }}>Pilih jenis kelamin</option>
                                        <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                        <option value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    </select>
                                </div>

                                <div class="form-field">
                                    <label for="tanggal_lahir">Tanggal Lahir</label>
                                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" min="1900-01-01" max="{{ date('Y-m-d') }}" required>
                                </div>

                                <div class="form-field">
                                    <label for="usia">Usia (Tahun)</label>
                                    <input type="number" id="usia" name="usia" value="{{ old('usia') }}" placeholder="Otomatis dari tanggal lahir" readonly required>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- DAFTAR GEJALA -->
                    <section class="screening-card">
                        <div class="card-title">Gejala yang Dialami</div>
                        <div class="card-content">
                            <p class="instruction">Pilih "Ya" jika Anda mengalami gejala berikut, atau "Tidak" jika tidak mengalaminya.</p>

                            <div class="symptom-list">
                                <div class="symptom-row">
                                    <div class="symptom-question">Apakah Anda sering merasa lemah, lesu, dan mudah lelah saat beraktivitas?</div>
                                    <div class="radio-group">
                                        <label><input type="radio" name="kelemahan_kelelahan" value="Ya" {{ old('kelemahan_kelelahan') === 'Ya' ? 'checked' : '' }} required> Ya</label>
                                        <label><input type="radio" name="kelemahan_kelelahan" value="Tidak" {{ old('kelemahan_kelelahan') === 'Tidak' ? 'checked' : '' }}> Tidak</label>
                                    </div>
                                </div>

                                <div class="symptom-row">
                                    <div class="symptom-question">Apakah Anda sering merasa pusing atau berkunang-kunang?</div>
                                    <div class="radio-group">
                                        <label><input type="radio" name="pusing" value="Ya" {{ old('pusing') === 'Ya' ? 'checked' : '' }} required> Ya</label>
                                        <label><input type="radio" name="pusing" value="Tidak" {{ old('pusing') === 'Tidak' ? 'checked' : '' }}> Tidak</label>
                                    </div>
                                </div>

                                <div class="symptom-row">
                                    <div class="symptom-question">Apakah jantung Anda sering berdebar lebih cepat dari biasanya?</div>
                                    <div class="radio-group">
                                        <label><input type="radio" name="jantung_berdebar" value="Ya" {{ old('jantung_berdebar') === 'Ya' ? 'checked' : '' }} required> Ya</label>
                                        <label><input type="radio" name="jantung_berdebar" value="Tidak" {{ old('jantung_berdebar') === 'Tidak' ? 'checked' : '' }}> Tidak</label>
                                    </div>
                                </div>

                                <div class="symptom-row">
                                    <div class="symptom-question">Apakah Anda sering mengalami sesak napas atau napas pendek saat beraktivitas?</div>
                                    <div class="radio-group">
                                        <label><input type="radio" name="sesak_napas" value="Ya" {{ old('sesak_napas') === 'Ya' ? 'checked' : '' }} required> Ya</label>
                                        <label><input type="radio" name="sesak_napas" value="Tidak" {{ old('sesak_napas') === 'Tidak' ? 'checked' : '' }}> Tidak</label>
                                    </div>
                                </div>

                                <div class="symptom-row">
                                    <div class="symptom-question">Apakah Anda mengalami hipotensi (tekanan darah rendah)?</div>
                                    <div class="radio-group">
                                        <label><input type="radio" name="hipotensi" value="Ya" {{ old('hipotensi') === 'Ya' ? 'checked' : '' }} required> Ya</label>
                                        <label><input type="radio" name="hipotensi" value="Tidak" {{ old('hipotensi') === 'Tidak' ? 'checked' : '' }}> Tidak</label>
                                    </div>
                                </div>

                                <div class="symptom-row">
                                    <div class="symptom-question">Apakah anda sering mengalami perubahan warna tinja?</div>
                                    <div class="radio-group">
                                        <label><input type="radio" name="perubahan_warna_tinja" value="Ya" {{ old('perubahan_warna_tinja') === 'Ya' ? 'checked' : '' }} required> Ya</label>
                                        <label><input type="radio" name="perubahan_warna_tinja" value="Tidak" {{ old('perubahan_warna_tinja') === 'Tidak' ? 'checked' : '' }}> Tidak</label>
                                    </div>
                                </div>

                                <div class="symptom-row">
                                    <div class="symptom-question">Apakah kulit atau bagian dalam kelopak mata Anda tampak pucat?</div>
                                    <div class="radio-group">
                                        <label><input type="radio" name="pucat" value="Ya" {{ old('pucat') === 'Ya' ? 'checked' : '' }} required> Ya</label>
                                        <label><input type="radio" name="pucat" value="Tidak" {{ old('pucat') === 'Tidak' ? 'checked' : '' }}> Tidak</label>
                                    </div>
                                </div>

                                @foreach ($gejalaTambahan as $g)
                                    <div class="symptom-row">
                                        <div class="symptom-question">Apakah Anda mengalami {{ mb_strtolower($g->nama) }}?</div>
                                        <div class="radio-group">
                                            <label><input type="radio" name="tambahan[{{ $g->kode }}]" value="Ya" {{ old('tambahan.'.$g->kode) === 'Ya' ? 'checked' : '' }} required> Ya</label>
                                            <label><input type="radio" name="tambahan[{{ $g->kode }}]" value="Tidak" {{ old('tambahan.'.$g->kode) === 'Tidak' ? 'checked' : '' }}> Tidak</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </section>

                    <div class="button-container">
                        <button type="submit" class="result-button">
                            <span>Periksa Hasil</span>
                            <span class="button-arrow">→</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- KOLOM KANAN -->
            <aside class="screening-sidebar">
                <div class="sidebar-card">
                    <div class="sidebar-title">
                        <span class="sidebar-icon">💡</span>
                        <span>Petunjuk Pengisian</span>
                    </div>

                    <div class="instruction-list">
                        <div class="instruction-item">
                            <span class="instruction-dot"></span>
                            <p>Jawablah pertanyaan sesuai dengan kondisi anda</p>
                        </div>
                        <div class="instruction-item">
                            <span class="instruction-dot"></span>
                            <p>Jika anda mengalami gejala tersebut pilih "Ya"</p>
                        </div>
                        <div class="instruction-item">
                            <span class="instruction-dot"></span>
                            <p>Jika anda tidak mengalami gejala tersebut pilih "Tidak"</p>
                        </div>
                        <div class="instruction-item">
                            <span class="instruction-dot"></span>
                            <p>Pastikan seluruh pertanyaan telah terisi sebelum melanjutkan</p>
                        </div>
                        <div class="instruction-item">
                            <span class="instruction-dot"></span>
                            <p>Tekan tombol "Periksa Hasil" untuk melihat prediksi</p>
                        </div>
                    </div>
                </div>

                <div class="sidebar-card blood-pressure-card">
                    <div class="sidebar-title">
                        <span class="sidebar-icon">🩺</span>
                        <span>Tekanan Darah</span>
                    </div>
                    <p>Menurut Kementerian Kesehatan (Kemenkes), tekanan darah yang normal adalah antara 90/60 mmHg dan 120/80 mmHg.</p>
                </div>
            </aside>

        </div>
    </main>

    <script>
        const tanggalLahirInput = document.getElementById('tanggal_lahir');
        const usiaInput = document.getElementById('usia');

        function hitungUsia() {
            const nilaiTanggal = tanggalLahirInput.value;
            if (!nilaiTanggal) {
                usiaInput.value = '';
                return;
            }

            const birthDate = new Date(nilaiTanggal + 'T00:00:00');
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            if (isNaN(birthDate.getTime()) || birthDate > today || birthDate.getFullYear() < 1900) {
                usiaInput.value = '';
                return;
            }

            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();

            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }

            usiaInput.value = age >= 0 ? age : '';
        }

        tanggalLahirInput.addEventListener('input', hitungUsia);
        tanggalLahirInput.addEventListener('change', hitungUsia);
        if (tanggalLahirInput.value) {
            hitungUsia();
        }

        document.getElementById('screeningForm').addEventListener('submit', function (event) {
            const messageBox = document.getElementById('validationMessage');
            const nama = document.getElementById('nama').value.trim();
            const jenisKelamin = document.getElementById('jenis_kelamin').value;
            const tanggalLahir = tanggalLahirInput.value;
            const usia = usiaInput.value;
            const symptoms = [
                'kelemahan_kelelahan',
                'pusing',
                'jantung_berdebar',
                'sesak_napas',
                'hipotensi',
                'perubahan_warna_tinja',
                'pucat'
            ].concat(@json($namaTambahan));

            const allAnswered = symptoms.every(function (name) {
                return document.querySelector('input[name="' + name + '"]:checked') !== null;
            });

            if (!nama || !jenisKelamin || !tanggalLahir || usia === '' || !allAnswered) {
                event.preventDefault();
                messageBox.textContent = 'Pastikan data diri (termasuk tanggal lahir yang valid) dan seluruh pertanyaan gejala telah diisi sebelum menekan "Periksa Hasil".';
                messageBox.className = 'message error';
                messageBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    </script>
</body>
</html>
