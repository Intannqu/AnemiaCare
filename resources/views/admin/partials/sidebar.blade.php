@php
    $active = $active ?? '';
    $namaAdmin = Auth::user()->name ?? 'Admin';
    $inisial = mb_strtoupper(mb_substr($namaAdmin, 0, 1));

    $menuAdmin = [
        'dashboard' => ['label' => 'Dashboard', 'ikon' => '▦', 'url' => route('admin.dashboard')],
        'informasi' => ['label' => 'Informasi Anemia', 'ikon' => '♡', 'url' => route('admin.informasi-anemia')],
        'gejala' => ['label' => 'Data Gejala', 'ikon' => '☷', 'url' => route('admin.data-gejala')],
        'riwayat' => ['label' => 'Riwayat Pasien', 'ikon' => '◷', 'url' => route('admin.riwayat')],
    ];
@endphp

<style>
    /* Tata letak: sidebar tetap di kiri, konten mengisi sisanya. Berlaku sama di semua halaman admin. */
    body {
        margin: 0;
    }

    .app {
        display: flex !important;
        min-height: 100vh;
    }

    .app > .main {
        flex: 1 1 0;
        min-width: 0;
        margin-left: 0 !important;
    }

    .ac-sidebar {
        --ac-primary: #b42332;
        --ac-border: #eee3e4;

        box-sizing: border-box;
        position: sticky;
        top: 0;
        align-self: flex-start;
        flex: 0 0 258px;
        width: 258px;
        height: 100vh;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        padding: 25px 17px 18px;
        background: #fff7f7;
        border-right: 1px solid var(--ac-border);
        font-family: "Segoe UI", Arial, sans-serif;
        font-size: 16px;
        line-height: 1.5;
        color: #242124;
    }

    .ac-sidebar *,
    .ac-sidebar *::before,
    .ac-sidebar *::after {
        box-sizing: border-box;
    }

    :where(.ac-sidebar) a,
    :where(.ac-sidebar) button {
        font-family: inherit;
        color: inherit;
        text-decoration: none;
    }

    .ac-sidebar__brand {
        display: block;
        padding: 3px 10px 30px;
    }

    .ac-sidebar__brand-row {
        display: flex;
        align-items: center;
        gap: 9px;
        color: var(--ac-primary);
    }

    .ac-sidebar__mark {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 39px;
        height: 39px;
        border-radius: 13px;
        background: var(--ac-primary);
        color: #ffffff;
        font-size: 25px;
    }

    .ac-sidebar__name {
        font-size: 23px;
        font-weight: 700;
        letter-spacing: -.8px;
    }

    .ac-sidebar__caption {
        display: block;
        margin: 4px 0 0 48px;
        color: #9e525a;
        font-size: 10px;
    }

    .ac-sidebar__label {
        padding: 0 12px 10px;
        color: #a39a9c;
        font-size: 10px;
        font-weight: bold;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .ac-sidebar__menu {
        display: grid;
        gap: 7px;
    }

    .ac-sidebar__link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 13px;
        border-radius: 11px;
        color: #62585b;
        font-size: 14px;
        transition: .2s;
    }

    .ac-sidebar__link:hover {
        background: #f9e8e9;
        color: var(--ac-primary);
    }

    .ac-sidebar__link.is-active {
        background: var(--ac-primary);
        color: #ffffff;
        font-weight: 600;
        box-shadow: 0 6px 14px #b4233226;
    }

    .ac-sidebar__icon {
        width: 22px;
        text-align: center;
        font-size: 18px;
    }

    .ac-sidebar__bottom {
        margin-top: auto;
        padding-top: 25px;
    }

    .ac-sidebar__profile {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 13px 10px;
        border-top: 1px solid var(--ac-border);
    }

    .ac-sidebar__avatar {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 39px;
        height: 39px;
        border-radius: 50%;
        background: #f5d7da;
        color: var(--ac-primary);
        font-weight: bold;
    }

    .ac-sidebar__user {
        flex: 1;
        min-width: 0;
    }

    .ac-sidebar__user strong {
        display: block;
        overflow: hidden;
        font-size: 13px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .ac-sidebar__user span {
        color: #777078;
        font-size: 11px;
    }

    .ac-sidebar__logout {
        display: flex;
        align-items: center;
        gap: 11px;
        width: 100%;
        padding: 10px 13px;
        border: 0;
        border-radius: 10px;
        background: transparent;
        color: #776b6d;
        font-size: 13px;
        line-height: 1.5;
        text-align: left;
        cursor: pointer;
    }

    .ac-sidebar__logout:hover {
        background: #f9e8e9;
        color: var(--ac-primary);
    }

    @media (max-width: 1000px) {
        .ac-sidebar {
            flex-basis: 225px;
            width: 225px;
        }
    }

    @media (max-width: 760px) {
        .app {
            display: block !important;
        }

        .ac-sidebar {
            position: static;
            width: 100%;
            height: auto;
            padding: 15px;
            border-right: 0;
            border-bottom: 1px solid var(--ac-border);
        }

        .ac-sidebar__brand {
            padding: 0 5px 16px;
        }

        .ac-sidebar__label,
        .ac-sidebar__profile {
            display: none;
        }

        .ac-sidebar__menu {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 6px;
        }

        .ac-sidebar__link {
            padding: 10px;
            font-size: 13px;
        }

        .ac-sidebar__bottom {
            padding-top: 10px;
        }
    }
</style>

<aside class="ac-sidebar" aria-label="Navigasi admin">
    <a class="ac-sidebar__brand" href="{{ route('admin.dashboard') }}">
        <span class="ac-sidebar__brand-row">
            <span class="ac-sidebar__mark" aria-hidden="true">♥</span>
            <strong class="ac-sidebar__name">AnemiaCare</strong>
        </span>
        <small class="ac-sidebar__caption">Kenali Gejalanya, Jaga Kesehatanmu</small>
    </a>

    <div class="ac-sidebar__label">Menu utama</div>

    <nav class="ac-sidebar__menu">
        @foreach ($menuAdmin as $kunci => $item)
            <a href="{{ $item['url'] }}"
               class="ac-sidebar__link {{ $active === $kunci ? 'is-active' : '' }}"
               @if ($active === $kunci) aria-current="page" @endif>
                <span class="ac-sidebar__icon" aria-hidden="true">{{ $item['ikon'] }}</span>
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="ac-sidebar__bottom">
        <div class="ac-sidebar__profile">
            <div class="ac-sidebar__avatar" aria-hidden="true">{{ $inisial }}</div>
            <div class="ac-sidebar__user">
                <strong>{{ $namaAdmin }}</strong>
                <span>Administrator</span>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="ac-sidebar__logout">
                <span aria-hidden="true">↪</span>
                Keluar dari akun
            </button>
        </form>
    </div>
</aside>