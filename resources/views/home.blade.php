<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AnemiaCare | Sistem Deteksi Dini Penyakit Anemia</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-anemiacare.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-anemiacare.png') }}">


    <style>

        /* ==================================================
           RESET
        ================================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #222;
            background: #fff;
        }

        a {
            text-decoration: none;
            color: inherit;
        }


        /* ==================================================
           NAVBAR
        ================================================== */

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;

            background: rgba(255, 255, 255, 0.96);

            border-bottom: 1px solid #eeeeee;

            backdrop-filter: blur(10px);
        }

        .nav-container {
            max-width: 1200px;
            height: 75px;

            margin: auto;
            padding: 0 30px;

            display: flex;
            align-items: center;
            justify-content: space-between;
        }


        /* ==================================================
           LOGO
        ================================================== */

        .logo {
            display: flex;
            align-items: center;
            gap: 8px;

            color: #c8102e;

            font-size: 20px;
            font-weight: bold;
        }

        .logo-icon {
            width: 36px;
            height: 36px;

            border: 3px solid #c8102e;
            border-radius: 50%;

            position: relative;
        }

        .logo-icon::before {
            content: "♥";

            position: absolute;

            color: #c8102e;

            font-size: 21px;

            top: 3px;
            left: 5px;
        }

        .logo-text small {
            display: block;

            font-size: 6px;

            letter-spacing: 1px;

            font-weight: normal;
        }


        /* ==================================================
           MENU
        ================================================== */

        .nav-menu {
            display: flex;
            align-items: center;

            gap: 35px;
        }

        .nav-menu a {
            font-size: 14px;

            position: relative;

            padding: 8px 0;
        }

        .nav-menu a::after {
            content: "";

            position: absolute;

            left: 0;
            bottom: 0;

            width: 0;
            height: 2px;

            background: #c8102e;

            transition: .3s;
        }

        .nav-menu a:hover {
            color: #c8102e;
        }

        .nav-menu a:hover::after {
            width: 100%;
        }


        /* ==================================================
           LOGIN ADMIN BUTTON
        ================================================== */

        .login-admin {
            border: 1px solid #888;

            padding: 9px 24px;

            border-radius: 6px;

            font-size: 13px;

            transition: .3s;

            cursor: pointer;

            background: white;
        }

        .login-admin:hover {
            background: #c8102e;

            border-color: #c8102e;

            color: white;
        }


        /* ==================================================
           POPUP LOGIN

           SATU-SATUNYA POPUP LOGIN
        ================================================== */

        .login-modal {

            display: none;

            position: fixed;

            top: 0;
            left: 0;

            width: 100vw;
            height: 100vh;

            background: rgba(0, 0, 0, 0.50);

            z-index: 999999;

            align-items: center;
            justify-content: center;

            padding: 20px;
        }


        /* ==================================================
           KOTAK LOGIN
        ================================================== */

        .login-modal-box {

            position: relative;

            width: 500px;

            max-width: 100%;

            background: #ffffff;

            border-radius: 16px;

            padding: 40px;

            box-shadow:
                0 25px 70px rgba(0, 0, 0, 0.30);

            animation: loginModalAnimation 0.25s ease-out;
        }


        /* ==================================================
           ANIMASI
        ================================================== */

        @keyframes loginModalAnimation {

            from {
                opacity: 0;

                transform: scale(0.90);
            }

            to {
                opacity: 1;

                transform: scale(1);
            }

        }


        /* ==================================================
           HEADER LOGIN
        ================================================== */

        .login-modal-header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 8px;
        }

        .login-modal-header h2 {

            font-size: 30px;

            font-weight: 700;

            color: #222;
        }


        /* ==================================================
           TOMBOL CLOSE
        ================================================== */

        .login-modal-close {

            width: 38px;
            height: 38px;

            border: none;

            background: transparent;

            color: #555;

            font-size: 30px;

            line-height: 1;

            cursor: pointer;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            transition: .2s;
        }

        .login-modal-close:hover {

            background: #f5f5f5;

            color: #c8102e;
        }


        /* ==================================================
           DESKRIPSI
        ================================================== */

        .login-modal-description {

            margin-bottom: 30px;

            color: #666;

            font-size: 15px;

            line-height: 1.5;
        }


        /* ==================================================
           FORM GROUP
        ================================================== */

        .login-form-group {

            margin-bottom: 22px;
        }


        /* ==================================================
           LABEL
        ================================================== */

        .login-form-group label {

            display: block;

            margin-bottom: 8px;

            color: #333;

            font-size: 14px;

            font-weight: 600;
        }


        /* ==================================================
           INPUT
        ================================================== */

        .login-form-group input {

            width: 100%;

            height: 50px;

            padding: 0 15px;

            border: 1px solid #d0d0d0;

            border-radius: 7px;

            background: #fff;

            color: #222;

            font-size: 14px;

            outline: none;

            transition: .2s;
        }

        .login-form-group input:focus {

            border-color: #c8102e;

            box-shadow:
                0 0 0 3px rgba(200, 16, 46, 0.10);
        }


        /* ==================================================
           OPTIONS
        ================================================== */

        .login-options {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 25px;

            font-size: 13px;
        }

        .remember-login {

            display: flex;

            align-items: center;

            gap: 7px;

            color: #555;
        }

        .remember-login input {

            width: 15px;
            height: 15px;
        }

        .forgot-password {

            color: #c8102e;

            text-decoration: none;
        }

        .forgot-password:hover {

            text-decoration: underline;
        }


        /* ==================================================
           BUTTON LOGIN
        ================================================== */

        .login-submit {

            width: 100%;

            height: 50px;

            border: none;

            border-radius: 7px;

            background: #c8102e;

            color: white;

            font-size: 15px;

            font-weight: 700;

            cursor: pointer;

            transition: .2s;
        }

        .login-submit:hover {

            background: #a70d25;

            transform: translateY(-1px);
        }


        /* ==================================================
           REGISTER
        ================================================== */

        .login-register {

            margin-top: 22px;

            text-align: center;

            color: #666;

            font-size: 13px;
        }

        .login-register a {

            color: #c8102e;

            font-weight: 600;
        }


        /* ==================================================
           HERO
        ================================================== */

        .hero {

            min-height: 590px;

            background:

                radial-gradient(
                    circle at 85% 45%,
                    rgba(255,255,255,.7) 0,
                    rgba(255,255,255,.7) 20%,
                    transparent 20.5%
                ),

                linear-gradient(
                    135deg,
                    #ffffff 0%,
                    #ffe9eb 45%,
                    #ffc8cd 100%
                );
        }

        .hero-container {

            max-width: 1200px;

            min-height: 590px;

            margin: auto;

            padding: 60px 30px;

            display: grid;

            grid-template-columns: 1fr 1fr;

            align-items: center;

            gap: 50px;
        }

        .hero-content {
            max-width: 580px;
        }

        .hero-welcome {

            font-size: 18px;

            font-weight: bold;

            margin-bottom: 22px;
        }

        .hero-welcome i {
            font-weight: bold;
        }

        .hero h1 {

            font-size: 45px;

            line-height: 1.15;

            margin-bottom: 22px;
        }

        .hero-description {

            font-size: 17px;

            line-height: 1.7;

            color: #444;

            margin-bottom: 30px;
        }

        .btn-screening {

            display: inline-flex;

            align-items: center;

            gap: 20px;

            background: #c8102e;

            color: white;

            padding: 13px 22px;

            border-radius: 7px;

            font-size: 14px;

            font-weight: bold;

            box-shadow: 0 8px 20px rgba(200,16,46,.2);

            transition: .3s;
        }

        .btn-screening:hover {

            background: #a90e27;

            transform: translateY(-3px);
        }

        .arrow {
            font-size: 20px;
        }


        /* ==================================================
           HERO IMAGE
        ================================================== */

        .hero-image {

            display: flex;

            justify-content: center;

            align-items: center;
        }

        .hero-image img {

            width: 440px;

            height: 440px;

            object-fit: cover;

            border-radius: 50%;

            border: 14px solid rgba(255,255,255,.55);

            box-shadow: 0 15px 40px rgba(100,0,20,.1);
        }


        /* ==================================================
           SECTION
        ================================================== */

        .section {
            padding: 85px 30px;
        }

        .container {

            max-width: 1200px;

            margin: auto;
        }

        .section-title {

            font-size: 29px;

            margin-bottom: 35px;
        }


        /* ==================================================
           INFORMASI ANEMIA
        ================================================== */

        .information {

            background:
                linear-gradient(
                    180deg,
                    #ffd9dc 0%,
                    #fff 100%
                );
        }

        .anemia-card {

            max-width: 1050px;

            margin: auto;

            display: grid;

            grid-template-columns: 210px 1fr;

            gap: 35px;

            align-items: center;

            background: rgba(255,255,255,.7);

            border-radius: 20px;

            padding: 25px;

            box-shadow: 0 10px 30px rgba(0,0,0,.07);

            border: 1px solid rgba(255,255,255,.8);
        }

        .anemia-card img {

            width: 200px;

            height: 155px;

            object-fit: cover;

            border-radius: 17px;
        }

        .anemia-card h2 {

            font-size: 25px;

            margin-bottom: 15px;
        }

        .anemia-card p {

            font-size: 15px;

            line-height: 1.7;
        }


        /* ==================================================
           GEJALA
        ================================================== */

        .symptom-section {
            margin-top: 45px;
        }

        .symptom-section h2 {

            font-size: 26px;

            margin-bottom: 30px;
        }

        .symptoms {

            display: grid;

            grid-template-columns: repeat(4, 1fr);

            gap: 25px;
        }

        .symptom {

            text-align: center;

            padding: 20px 10px;

            border-radius: 16px;

            transition: .3s;
        }

        .symptom:hover {

            background: white;

            transform: translateY(-5px);

            box-shadow: 0 10px 25px rgba(0,0,0,.08);
        }

        .symptom-icon {

            width: 70px;

            height: 70px;

            margin: auto;

            margin-bottom: 13px;

            border-radius: 50%;

            background: white;

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 32px;

            box-shadow: 0 5px 15px rgba(0,0,0,.08);
        }

        .symptom-icon img {
            width: 75%;
            height: 75%;
            object-fit: contain;
        }

        .symptom-intro {

            max-width: 780px;

            margin: -12px 0 28px;

            font-size: 15px;

            line-height: 1.7;

            color: #444;
        }

        .symptom p {

            font-size: 14px;

            font-weight: 600;
        }


        /* ==================================================
           PENYEBAB
        ================================================== */

        .causes {

            position: relative;

            background:
                linear-gradient(
                    135deg,
                    #fff 0%,
                    #ffe0e3 100%
                );

            overflow: hidden;
        }

        .causes::before {

            content: "";

            position: absolute;

            width: 450px;

            height: 450px;

            left: -200px;

            bottom: -230px;

            border-radius: 50%;

            background: rgba(200,16,46,.12);
        }

        .cause-box {

            position: relative;

            z-index: 1;

            max-width: 1100px;

            margin: auto;

            padding: 30px 35px;

            background: rgba(255,255,255,.7);

            border: 1px solid #777;

            border-radius: 18px;

            box-shadow: 0 10px 30px rgba(0,0,0,.06);
        }

        .cause {

            display: grid;

            grid-template-columns: 30px 1fr;

            gap: 12px;

            margin-bottom: 20px;
        }

        .cause:last-child {
            margin-bottom: 0;
        }

        .cause-number {

            color: #c8102e;

            font-weight: bold;

            font-size: 17px;
        }

        .cause p {

            font-size: 15px;

            line-height: 1.6;
        }

        .cause-title {

            display: block;

            margin-bottom: 4px;

            font-size: 16px;

            color: #3a1a20;
        }


        /* ==================================================
           PENCEGAHAN
        ================================================== */

        .prevention {
            background: #fff;
        }

        .prevention-list {

            max-width: 900px;

            margin: auto;

            display: grid;

            grid-template-columns: repeat(3, 1fr);

            gap: 35px;
        }

        .prevention-card {

            min-height: 220px;

            background: #fafafa;

            border: 1px solid #ccc;

            border-radius: 18px;

            display: flex;

            flex-direction: column;

            align-items: center;

            justify-content: center;

            text-align: center;

            transition: .3s;
        }

        .prevention-card:hover {

            background: white;

            transform: translateY(-7px);

            border-color: #e49ba5;

            box-shadow: 0 12px 30px rgba(0,0,0,.09);
        }

        .prevention-icon {

            width: 80px;

            height: 80px;

            border-radius: 18px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: white;

            font-size: 42px;

            margin-bottom: 15px;
        }

        .prevention-card h3 {

            font-size: 16px;

            line-height: 1.5;

            padding: 0 18px;
        }

        .prevention-card p {

            margin-top: 8px;

            padding: 0 20px;

            font-size: 13px;

            line-height: 1.6;

            color: #666;
        }


        /* ==================================================
           INFORMASI LAINNYA
        ================================================== */

        .others {
            background: #fff5f6;
        }

        .other-list {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));

            gap: 24px;
        }

        .other-card {

            padding: 24px;

            background: #fff;

            border: 1px solid #f0d4d8;

            border-radius: 16px;
        }

        .other-card h3 {

            margin-bottom: 8px;

            font-size: 17px;
        }

        .other-card p {

            font-size: 14.5px;

            line-height: 1.7;

            color: #444;
        }


        /* ==================================================
           RESPONSIVE TABLET
        ================================================== */

        @media(max-width: 900px) {

            .nav-menu {
                gap: 15px;
            }

            .hero-container {

                grid-template-columns: 1fr;

                text-align: center;
            }

            .hero-content {
                margin: auto;
            }

            .hero-image {
                order: -1;
            }

            .hero-image img {

                width: 330px;

                height: 330px;
            }

            .symptoms {

                grid-template-columns: repeat(2, 1fr);
            }

            .anemia-card {

                grid-template-columns: 1fr;

                text-align: center;
            }

            .anemia-card img {
                margin: auto;
            }

            .prevention-list {

                grid-template-columns: repeat(3, 1fr);
            }

        }


        /* ==================================================
           RESPONSIVE HP
        ================================================== */

        @media(max-width: 600px) {

            .nav-container {
                padding: 0 18px;
            }

            .nav-menu {
                display: none;
            }

            .login-admin {

                padding: 8px 12px;

                font-size: 12px;
            }

            .hero-container {
                padding: 55px 20px;
            }

            .hero h1 {
                font-size: 34px;
            }

            .hero-description {
                font-size: 15px;
            }

            .hero-image img {

                width: 280px;

                height: 280px;
            }

            .section {
                padding: 65px 18px;
            }

            .section-title {
                font-size: 25px;
            }

            .symptoms {

                grid-template-columns: repeat(2, 1fr);

                gap: 10px;
            }

            .prevention-list {
                grid-template-columns: 1fr;
            }

            .cause-box {
                padding: 22px 18px;
            }

            .cause p {
                font-size: 14px;
            }


            /* POPUP HP */

            .login-modal-box {

                width: 100%;

                padding: 25px;

                border-radius: 12px;
            }

            .login-modal-header h2 {
                font-size: 25px;
            }

        }

    </style>

</head>


<body>

@php
    $pengertian = $informasi->get('pengertian', collect());
    $gejalaInfo = $informasi->get('gejala', collect());
    $penyebab = $informasi->get('penyebab', collect());
    $pencegahan = $informasi->get('pencegahan', collect());
    $lainnya = $informasi->get('lainnya', collect());
@endphp


<!-- ==================================================
     POPUP LOGIN ADMIN
================================================== -->

<div
    id="loginModal"
    class="login-modal"
>


    <div class="login-modal-box">


        <!-- HEADER -->

        <div class="login-modal-header">

            <h2>
                Login
            </h2>


            <button
                type="button"
                id="closeLoginModal"
                class="login-modal-close"
            >
                ×
            </button>

        </div>


        <!-- DESKRIPSI -->

        <p class="login-modal-description">

            Masuk untuk melanjutkan ke sistem AnemiaCare.

        </p>


        <!-- FORM -->

        <form id="loginForm" method="POST" action="{{ route('login.proses') }}">

            @csrf

            @error('email')
                <p class="login-error" role="alert" style="color:#b42332;font-size:14px;margin-bottom:12px;">{{ $message }}</p>
            @enderror


            <!-- USERNAME -->

            <div class="login-form-group">

                <label for="loginUsername">

                    Email

                </label>

                <input
                    type="email"
                    id="loginUsername"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                >

            </div>


            <!-- PASSWORD -->

            <div class="login-form-group">

                <label for="loginPassword">

                    Password

                </label>

                <input
                    type="password"
                    id="loginPassword"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >

            </div>


            <!-- OPTIONS -->

            {{-- <div class="login-options">


                <label class="remember-login">

                    <input
                        type="checkbox"
                        name="remember"
                    >

                    <span>
                        Ingat saya
                    </span>

                </label>


                <a
                    href="#"
                    class="forgot-password"
                >
                    Lupa password?
                </a>


            </div> --}}


            <!-- LOGIN -->

            <button
                type="submit"
                class="login-submit"
            >

                Login

            </button>


        </form>

    </div>

</div>


<!-- ==================================================
     NAVBAR
================================================== -->

@include('partials.navbar', ['active' => 'home', 'loginModal' => true])


<!-- ==================================================
     HERO
================================================== -->

<section class="hero">

    <div class="hero-container">


        <div class="hero-content">


            <div class="hero-welcome">

                Selamat Datang, Sistem Deteksi

                <br>

                <i>
                    Dini Penyakit Anemia
                </i>

            </div>


            <h1>

                Yuk, jaga kesehatan Anda

                <br>

                sejak dini!

            </h1>


            <p class="hero-description">

                Sistem ini membantu Anda melakukan
                deteksi dini anemia menggunakan
                Algoritma Naive Bayes

            </p>


            <a
                href="/skrining"
                class="btn-screening"
            >

                Mulai Skrining

                <span class="arrow">
                    →
                </span>

            </a>


        </div>


        <div class="hero-image">

            <img
                src="{{ asset('images/bg-depan.png') }}"
                alt="Ilustrasi gejala anemia"
            >

        </div>


    </div>

</section>


<!-- ==================================================
     INFORMASI ANEMIA
================================================== -->

<section
    class="section information"
    id="informasi"
>


    <div class="container">


        @foreach ($pengertian as $item)

        <div class="anemia-card">


            <img
                src="{{ asset('images/ilus-anemia.png') }}"
                alt="Ilustrasi anemia"
            >


            <div>

                <h2>
                    {{ $item->judul }}
                </h2>


                <p>
                    {!! nl2br(e($item->deskripsi)) !!}
                </p>

            </div>


        </div>

        @endforeach


        <!-- GEJALA -->

        <div
            class="symptom-section"
            id="tentang"
        >

            <h2>
                Apa Saja Gejala Anemia
            </h2>


            @foreach ($gejalaInfo as $item)
                <p class="symptom-intro">
                    {!! nl2br(e($item->deskripsi)) !!}
                </p>
            @endforeach


            <div class="symptoms">


                <div class="symptom">

                    <div class="symptom-icon">
                        <img src="{{ asset('images/kelemahan.png') }}" alt="Kelemahan dan kelelahan">
                    </div>

                    <p>
                        Kelemahan & Kelelahan
                    </p>

                </div>


                <div class="symptom">

                    <div class="symptom-icon">
                        <img src="{{ asset('images/jantung.png') }}" alt="Jantung berdebar">
                    </div>

                    <p>
                        Jantung Berdebar
                    </p>

                </div>


                <div class="symptom">

                    <div class="symptom-icon">
                        <img src="{{ asset('images/sesak.png') }}" alt="Sesak napas">
                    </div>

                    <p>
                        Sesak Nafas
                    </p>

                </div>


                <div class="symptom">

                    <div class="symptom-icon">
                        <img src="{{ asset('images/pucat.png') }}" alt="Pucat">
                    </div>

                    <p>
                        Pucat
                    </p>

                </div>


                <div class="symptom">

                    <div class="symptom-icon">
                        <img src="{{ asset('images/pusing.png') }}" alt="Pusing">
                    </div>

                    <p>
                        Pusing
                    </p>

                </div>


                <div class="symptom">

                    <div class="symptom-icon">
                        <img src="{{ asset('images/hipotensi.png') }}" alt="Hipotensi">
                    </div>

                    <p>
                        Hipotensi
                    </p>

                </div>


                <div class="symptom">

                    <div class="symptom-icon">
                        <img src="{{ asset('images/perubahan.png') }}" alt="Perubahan warna tinja">
                    </div>

                    <p>
                        Perubahan Warna Tinja
                    </p>

                </div>


            </div>

        </div>

    </div>

</section>


<!-- ==================================================
     PENYEBAB ANEMIA
================================================== -->

@if ($penyebab->isNotEmpty())

<section class="section causes">

    <div class="container">


        <h2 class="section-title">
            Apa Sih Penyebab Anemia?
        </h2>


        <div class="cause-box">

            @foreach ($penyebab as $item)

                <div class="cause">

                    <div class="cause-number">
                        {{ $loop->iteration }}
                    </div>

                    <div>

                        <strong class="cause-title">
                            {{ $item->judul }}
                        </strong>

                        <p>
                            {!! nl2br(e($item->deskripsi)) !!}
                        </p>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>

@endif


<!-- ==================================================
     PENCEGAHAN
================================================== -->

@if ($pencegahan->isNotEmpty())

<section
    class="section prevention"
    id="skrining"
>

    <div class="container">


        <h2 class="section-title">

            Bagaimana Cara Mencegah Anemia?

        </h2>


        <div class="prevention-list">

            @foreach ($pencegahan as $item)

                <div class="prevention-card">

                    <div class="prevention-icon">
                        {{ $item->ikon ?: '🩺' }}
                    </div>

                    <h3>
                        {{ $item->judul }}
                    </h3>

                    <p>
                        {{ $item->deskripsi }}
                    </p>

                </div>

            @endforeach

        </div>

    </div>

</section>

@endif


@if ($lainnya->isNotEmpty())

<!-- ==================================================
     INFORMASI LAINNYA
================================================== -->

<section class="section others" id="lainnya">

    <div class="container">


        <h2 class="section-title">
            Informasi Lainnya
        </h2>


        <div class="other-list">

            @foreach ($lainnya as $item)

                <article class="other-card">

                    <div class="prevention-icon">
                        {{ $item->ikon ?: '🩺' }}
                    </div>

                    <h3>
                        {{ $item->judul }}
                    </h3>

                    <p>
                        {!! nl2br(e($item->deskripsi)) !!}
                    </p>

                </article>

            @endforeach

        </div>

    </div>

</section>

@endif


<!-- ==================================================
     FOOTER
================================================== -->

@include('partials.footer')


<!-- ==================================================
     JAVASCRIPT LOGIN
================================================== -->

<script>

document.addEventListener("DOMContentLoaded", function () {


    const openLoginButton =
        document.getElementById("openLoginModal");


    const loginModal =
        document.getElementById("loginModal");


    const closeLoginButton =
        document.getElementById("closeLoginModal");


    const loginForm =
        document.getElementById("loginForm");


    /* ==============================================
       BUKA POPUP
    ============================================== */

    openLoginButton.addEventListener("click", function () {

        loginModal.style.display = "flex";

        document.body.style.overflow = "hidden";

    });


    /* ==============================================
       TUTUP POPUP DENGAN X
    ============================================== */

    closeLoginButton.addEventListener("click", function () {

        loginModal.style.display = "none";

        document.body.style.overflow = "";

    });


    /* ==============================================
       TUTUP JIKA KLIK AREA GELAP
    ============================================== */

    loginModal.addEventListener("click", function (event) {

        if (event.target === loginModal) {

            loginModal.style.display = "none";

            document.body.style.overflow = "";

        }

    });


    /* ==============================================
       TUTUP DENGAN TOMBOL ESC
    ============================================== */

    document.addEventListener("keydown", function (event) {

        if (
            event.key === "Escape" &&
            loginModal.style.display === "flex"
        ) {

            loginModal.style.display = "none";

            document.body.style.overflow = "";

        }

    });


    /* ==============================================
       FORM LOGIN
    ============================================== */

    if (new URLSearchParams(window.location.search).has("login")) {

        loginModal.style.display = "flex";

        document.body.style.overflow = "hidden";

    }


});

</script>


</body>

</html>
