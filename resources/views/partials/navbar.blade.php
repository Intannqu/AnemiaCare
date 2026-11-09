@php
    $active = $active ?? '';
    $loginModal = $loginModal ?? false;
@endphp

<style>
    .ac-navbar {
        position: sticky;
        top: 0;
        z-index: 1000;
        background: rgba(255, 255, 255, 0.96);
        border-bottom: 1px solid #eeeeee;
        backdrop-filter: blur(10px);
        font-family: Arial, Helvetica, sans-serif;
        font-size: 16px;
        line-height: 1.25;
        box-sizing: border-box;
    }

    .ac-navbar *,
    .ac-navbar *::before,
    .ac-navbar *::after {
        box-sizing: border-box;
    }

    :where(.ac-navbar) a {
        color: inherit;
        text-decoration: none;
    }

    .ac-navbar__container {
        max-width: 1200px;
        min-height: 75px;
        margin: 0 auto;
        padding: 0 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .ac-navbar__logo {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        color: #c8102e;
        font-size: 20px;
        font-weight: bold;
    }

    .ac-navbar__logo-icon {
        position: relative;
        width: 36px;
        height: 36px;
        border: 3px solid #c8102e;
        border-radius: 50%;
    }

    .ac-navbar__logo-icon::before {
        content: "♥";
        position: absolute;
        top: 3px;
        left: 5px;
        color: #c8102e;
        font-size: 21px;
    }

    .ac-navbar__logo small {
        display: block;
        margin-top: 2px;
        font-size: 8px;
        font-weight: normal;
        letter-spacing: .5px;
        white-space: nowrap;
    }

    .ac-navbar__menu {
        display: flex;
        align-items: center;
        gap: 35px;
    }

    .ac-navbar__link {
        position: relative;
        padding: 8px 0;
        color: #222222;
        font-size: 14px;
        white-space: nowrap;
    }

    .ac-navbar__link::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 0;
        height: 2px;
        background: #c8102e;
        transition: width .3s;
    }

    .ac-navbar__link:hover,
    .ac-navbar__link.is-active {
        color: #c8102e;
    }

    .ac-navbar__link:hover::after,
    .ac-navbar__link.is-active::after {
        width: 100%;
    }

    .ac-navbar__login {
        display: inline-block;
        padding: 9px 24px;
        border: 1px solid #888888;
        border-radius: 6px;
        background: #ffffff;
        color: #222222;
        font-family: inherit;
        font-size: 13px;
        line-height: 1.25;
        white-space: nowrap;
        cursor: pointer;
        transition: .3s;
    }

    .ac-navbar__login:hover {
        border-color: #c8102e;
        background: #c8102e;
        color: #ffffff;
    }

    @media (max-width: 900px) {
        .ac-navbar__container {
            flex-wrap: wrap;
            padding: 12px 20px;
            row-gap: 10px;
        }

        .ac-navbar__menu {
            order: 3;
            width: 100%;
            justify-content: space-between;
            gap: 12px;
        }
    }

    @media (max-width: 480px) {
        .ac-navbar__logo small {
            display: none;
        }

        .ac-navbar__link {
            font-size: 13px;
        }
    }
</style>

<header class="ac-navbar">
    <div class="ac-navbar__container">

        <a href="{{ route('home') }}" class="ac-navbar__logo">
            <img src="{{ asset('images/logo-anemiacare.png') }}" alt="AnemiaCare" class="ac-navbar__logo-img">
        </a>

        <nav class="ac-navbar__menu" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="ac-navbar__link {{ $active === 'home' ? 'is-active' : '' }}">
                Informasi Anemia
            </a>
            <a href="{{ route('tentang.sistem') }}" class="ac-navbar__link {{ $active === 'tentang' ? 'is-active' : '' }}">
                Tentang Sistem
            </a>
            <a href="{{ route('skrining') }}" class="ac-navbar__link {{ $active === 'skrining' ? 'is-active' : '' }}">
                Skrining Anemia
            </a>
        </nav>

        @if ($loginModal)
            <button type="button" class="ac-navbar__login" id="openLoginModal">Login Admin</button>
        @else
            <a href="{{ route('home', ['login' => 1]) }}" class="ac-navbar__login">Login Admin</a>
        @endif

    </div>
</header>