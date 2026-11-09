{{--
    Footer halaman publik (satu-satunya sumber, dipakai home, tentang sistem, skrining, hasil deteksi).
    Logo memakai public/images/logo-anemiacare.png.
--}}

<style>
    .ac-footer {
        box-sizing: border-box;
        padding: 40px 30px 24px;
        border-top: 1px solid #f5c6cc;
        background: linear-gradient(180deg, #fff5f6 0%, #ffe3e6 100%);
        color: #4a3a3d;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 16px;
        line-height: 1.5;
    }

    .ac-footer *,
    .ac-footer *::before,
    .ac-footer *::after {
        box-sizing: border-box;
    }

    :where(.ac-footer) a {
        color: inherit;
        text-decoration: none;
    }

    .ac-footer__container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .ac-footer__brand img {
        display: block;
        width: auto;
        height: 52px;
    }

    .ac-footer__links {
        display: flex;
        flex-wrap: wrap;
        gap: 14px 28px;
        font-size: 14px;
    }

    .ac-footer__links a {
        transition: color .2s;
    }

    .ac-footer__links a:hover {
        color: #c8102e;
    }

    .ac-footer__bottom {
        max-width: 1200px;
        margin: 26px auto 0;
        padding-top: 18px;
        border-top: 1px solid #f0b9c0;
        color: #7a6569;
        font-size: 12.5px;
        line-height: 1.7;
        text-align: center;
    }

    @media (max-width: 600px) {
        .ac-footer {
            padding: 32px 18px 20px;
        }

        .ac-footer__container {
            flex-direction: column;
            gap: 18px;
            text-align: center;
        }

        .ac-footer__links {
            justify-content: center;
            gap: 14px 22px;
        }
    }
</style>

<footer class="ac-footer">
    <div class="ac-footer__container">

        <a href="{{ route('home') }}" class="ac-footer__brand">
            <img src="{{ asset('images/logo-anemiacare.png') }}" alt="AnemiaCare">
        </a>

        <nav class="ac-footer__links" aria-label="Navigasi footer">
            <a href="{{ route('home') }}">Informasi Anemia</a>
            <a href="{{ route('tentang.sistem') }}">Tentang Sistem</a>
            <a href="{{ route('skrining') }}">Skrining Anemia</a>
        </nav>

    </div>

    <div class="ac-footer__bottom">
        Sistem Deteksi Dini Penyakit Anemia menggunakan Algoritma Naive Bayes.
        <br>
        Hasil skrining bukan diagnosis medis, konsultasikan dengan dokter atau tenaga kesehatan.
        <br>
        &copy; {{ now()->year }} AnemiaCare
    </div>
</footer>
