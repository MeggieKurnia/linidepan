<header class="nav" data-nav>
    <div class="nav__bar">
        <a class="brand" href="{{ route('home') }}" aria-label="LiniDepan — kembali ke beranda">
            <img class="brand__mark" src="{{ asset('favicon.svg') }}" alt="LiniDepan" width="40" height="40">
        </a>

        <nav class="nav__desktop" aria-label="Navigasi utama">
            <a class="nav__link {{ request()->routeIs('work.*') ? 'is-active' : '' }}" href="{{ route('work.index') }}" @if(request()->routeIs('work.*')) aria-current="page" @endif>
                <span class="nav__link-index">01</span>
                <span class="nav__link-text">Karya</span>
            </a>
            <a class="nav__link {{ request()->routeIs('services.*') ? 'is-active' : '' }}" href="{{ route('services.index') }}" @if(request()->routeIs('services.*')) aria-current="page" @endif>
                <span class="nav__link-index">02</span>
                <span class="nav__link-text">Layanan</span>
            </a>
            <a class="nav__link {{ request()->routeIs('about') ? 'is-active' : '' }}" href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>
                <span class="nav__link-index">03</span>
                <span class="nav__link-text">Tentang</span>
            </a>
            <a class="nav__link {{ request()->routeIs('process') ? 'is-active' : '' }}" href="{{ route('process') }}" @if(request()->routeIs('process')) aria-current="page" @endif>
                <span class="nav__link-index">04</span>
                <span class="nav__link-text">Proses</span>
            </a>
            <a class="nav__link {{ request()->routeIs('journal.*') ? 'is-active' : '' }}" href="{{ route('journal.index') }}" @if(request()->routeIs('journal.*')) aria-current="page" @endif>
                <span class="nav__link-index">05</span>
                <span class="nav__link-text">Journal</span>
            </a>
        </nav>

        <a class="nav__cta" href="{{ route('home') }}#bedah-masalah" data-magnetic>
            <span>Diskusikan masalah</span>
            <span class="nav__cta-arrow" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none"><path d="M3 13 13 3M5 3h8v8" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
        </a>

        <button class="menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="mobile-menu" data-menu-toggle>
            <span class="menu-toggle__label">Menu</span>
            <span class="menu-toggle__lines" aria-hidden="true"><span></span><span></span></span>
        </button>
    </div>
</header>

<div class="mobile-menu" id="mobile-menu" aria-hidden="true" data-mobile-menu>
    <div class="mobile-menu__inner">
        <div class="mobile-menu__meta">
            <span class="availability"><i></i> Tersedia untuk proyek baru</span>
            <span class="mobile-menu__place">Jakarta — 06°12′S</span>
        </div>
        <nav class="mobile-menu__nav" aria-label="Navigasi mobile">
            <a href="{{ route('work.index') }}"><span>01</span>Karya</a>
            <a href="{{ route('services.index') }}"><span>02</span>Layanan</a>
            <a href="{{ route('about') }}"><span>03</span>Tentang</a>
            <a href="{{ route('process') }}"><span>04</span>Proses</a>
            <a href="{{ route('journal.index') }}"><span>05</span>Journal</a>
            <a href="{{ route('contact') }}"><span>06</span>Kontak</a>
        </nav>
        <div class="mobile-menu__foot">
            <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>
            <p>{{ config('site.address.display') }}</p>
        </div>
    </div>
</div>
